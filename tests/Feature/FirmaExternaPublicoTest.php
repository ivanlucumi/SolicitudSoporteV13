<?php

namespace Tests\Feature;

use App\Models\SoporteUsuario;
use App\Models\User;
use App\Services\Mail\MultiAccountMailService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class FirmaExternaPublicoTest extends TestCase
{
    /** @var array<int, Email> */
    public static array $capturedEmails = [];

    protected function setUp(): void
    {
        parent::setUp();
        self::$capturedEmails = [];

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('cedula')->nullable();
                $table->string('name')->default('Tecnico');
                $table->string('lastname')->nullable()->default('SIRIS');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('rol')->default('2');
                $table->longText('firma')->nullable();
                $table->integer('cambiopassword')->default(1);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('despachos')) {
            Schema::create('despachos', function (Blueprint $table) {
                $table->string('codigoDespacho')->primary();
                $table->string('nombreDespacho');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('notificaciones_popup')) {
            Schema::create('notificaciones_popup', function (Blueprint $table) {
                $table->id();
                $table->string('titulo')->nullable();
                $table->text('mensaje')->nullable();
                $table->boolean('activo')->default(false);
                $table->unsignedInteger('version_envio')->default(1);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('soporte_usuarios_pdf')) {
            Schema::create('soporte_usuarios_pdf', function (Blueprint $table) {
                $table->id();
                $table->string('num_caso')->nullable();
                $table->string('gestion')->nullable();
                $table->unsignedBigInteger('tecnico_id')->nullable();
                $table->string('estado_soporte')->default('PENDIENTE_FIRMA');
                $table->string('fecha_solicitud')->nullable();
                $table->string('hora_solicitud')->nullable();
                $table->string('medio_solicitud')->nullable();
                $table->string('seccional')->nullable();
                $table->string('despacho')->nullable();
                $table->string('despacho_id')->nullable();
                $table->string('correo_despacho')->nullable();
                $table->string('direccion')->nullable();
                $table->string('cedula')->nullable();
                $table->string('nombre')->nullable();
                $table->string('apellido')->nullable();
                $table->string('correo_empleado')->nullable();
                $table->string('ciudad')->nullable();
                $table->string('cargo')->nullable();
                $table->string('telefono')->nullable();
                $table->text('falla_reportada')->nullable();
                $table->string('fecha_atencion')->nullable();
                $table->string('hora_atencion')->nullable();
                $table->string('nombre_tecnico')->nullable();
                $table->string('tipo_servicio')->nullable();
                $table->string('placa')->nullable();
                $table->string('serial_equipo')->nullable();
                $table->string('marca_equipo')->nullable();
                $table->string('modelo_equipo')->nullable();
                $table->string('sistema_operativo')->nullable();
                $table->string('antivirus')->nullable();
                $table->string('ver_antivirus')->nullable();
                $table->string('agente_ivanti')->nullable();
                $table->string('office')->nullable();
                $table->string('equipo_dominio')->nullable();
                $table->string('elementos_de_soporte')->nullable();
                $table->string('requiere_repuesto')->nullable();
                $table->text('diagnostico')->nullable();
                $table->text('solucion')->nullable();
                $table->text('observacion_cliente')->nullable();
                $table->text('observacion_tecnico')->nullable();
                $table->integer('disposicion')->nullable();
                $table->integer('conocimiento_tec')->nullable();
                $table->integer('tiempo_aten')->nullable();
                $table->integer('avance_caso')->nullable();
                $table->longText('firma')->nullable();
                $table->longText('firma_tecnico')->nullable();
                $table->string('ip_firma')->nullable();
                $table->timestamps();
            });
        }
    }

    private function seedCasoPendiente(): SoporteUsuario
    {
        $tecnico = User::create([
            'cedula' => '16999888',
            'name' => 'Ingeniero',
            'lastname' => 'Prueba',
            'email' => 'tecnico.firma@disajcali.gov.co',
            'password' => Hash::make('TechPass123!'),
            'rol' => '2',
            'firma' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=',
            'cambiopassword' => 1,
        ]);

        DB::table('despachos')->insert([
            'codigoDespacho' => '76001001',
            'nombreDespacho' => 'Juzgado 01 Civil Municipal de Cali',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $soporte = new SoporteUsuario([
            'num_caso' => 'INC-47010',
            'gestion' => 'ONSITE',
            'tecnico_id' => $tecnico->id,
            'estado_soporte' => 'PENDIENTE_FIRMA',
            'fecha_solicitud' => '2026-11-11',
            'hora_solicitud' => '09:00',
            'seccional' => 'CALI',
            'despacho' => 'Juzgado 01 Civil Municipal de Cali',
            'despacho_id' => '76001001',
            'cedula' => '94000111',
            'nombre' => 'Carlos',
            'apellido' => 'Rojas',
            'correo_empleado' => 'carlos.rojas@cendoj.ramajudicial.gov.co',
            'ciudad' => 'Cali',
            'direccion' => 'Palacio de Justicia',
            'telefono' => '3001112233',
            'falla_reportada' => 'Falla de red',
            'fecha_atencion' => '2026-11-11',
            'hora_atencion' => '10:00',
            'nombre_tecnico' => 'Ingeniero Prueba',
            'elementos_de_soporte' => 'NO',
            'requiere_repuesto' => 'NO',
        ]);
        $soporte->id = 47010;
        $soporte->save();

        return $soporte->fresh();
    }

    public function test_get_directo_en_firma_no_arroja_405_y_redirige_de_forma_segura(): void
    {
        $soporte = $this->seedCasoPendiente();

        // 1. Acceso GET directo a soporte inexistente -> redirige limpio a / con warning (NO 405)
        $noExiste = $this->get('/firma/documento/soporte/999999');
        $noExiste->assertStatus(302);
        $noExiste->assertRedirect('/');
        $noExiste->assertSessionHas('warning');

        // 2. Acceso GET directo a /firma/documento/soporte/47010 sin sesión previa -> resuelve y redirige directamente a la URL completa (NO 405)
        $urlCompleta = "/firma/documento/soporte/{$soporte->id}/{$soporte->num_caso}/{$soporte->tecnico_id}/{$soporte->fecha_atencion}";
        $sinSesion = $this->get('/firma/documento/soporte/' . $soporte->id);
        $sinSesion->assertStatus(302);
        $sinSesion->assertRedirect($urlCompleta);
        $sinSesion->assertSessionHas('warning');

        // 3. Abrir enlace completo válido guarda URL relativa en sesión y muestra formulario con action relativo
        $vistaFirma = $this->get($urlCompleta);
        $vistaFirma->assertOk();
        $vistaFirma->assertSee('action="/firma/documento/soporte/' . $soporte->id . '"', false);
        $vistaFirma->assertSee('.alert.fade.in', false);

        // 4. Si el navegador recarga o degrada POST->GET sobre /firma/documento/soporte/47010 dentro de la misma sesión,
        //    redirige limpiamente de vuelta al formulario autorizado en lugar de explotar con MethodNotAllowedHttpException (405)
        $recuperacionGet = $this->get('/firma/documento/soporte/' . $soporte->id);
        $recuperacionGet->assertRedirect($urlCompleta);
        $recuperacionGet->assertSessionHas('warning');

        // 5. Manejo global de MethodNotAllowedHttpException: método no admitido como PATCH o DELETE redirige sin arrojar pantalla 405
        $unsupportedMethod = $this->patch('/firma/documento/soporte/' . $soporte->id);
        $unsupportedMethod->assertStatus(302);
        $unsupportedMethod->assertRedirect($urlCompleta);
    }

    public function test_validacion_fallida_regresa_al_formulario_completo_conservando_calificaciones(): void
    {
        $soporte = $this->seedCasoPendiente();
        $urlCompleta = "/firma/documento/soporte/{$soporte->id}/{$soporte->num_caso}/{$soporte->tecnico_id}/{$soporte->fecha_atencion}";

        // Autorizar sesión abriendo el enlace completo primero y verificando redirección con errores e input retenido
        $this->get($urlCompleta)->assertOk();

        $reRender = $this->followingRedirects()
            ->post('/firma/documento/soporte/' . $soporte->id, [
                '_method' => 'PUT',
                'disposicion' => 5,
                'conocimiento_tec' => 5,
                'tiempo_aten' => 4,
                'avance_caso' => 5,
                'observacion_cliente' => '',
                'firma' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=',
            ]);

        $reRender->assertOk();
        $reRender->assertSee('Caso N°', false);
        $reRender->assertSee('id="disposicion_5" value="5" checked', false);
        $reRender->assertSee('Por favor escriba sus comentarios u observaciones sobre el servicio recibido.');
        $this->assertSame('PENDIENTE_FIRMA', $soporte->fresh()->estado_soporte);
    }

    public function test_firma_exitosa_actualiza_soporte_y_envia_pdf_con_failover_multicuenta(): void
    {
        $soporte = $this->seedCasoPendiente();
        $urlCompleta = "/firma/documento/soporte/{$soporte->id}/{$soporte->num_caso}/{$soporte->tecnico_id}/{$soporte->fecha_atencion}";

        Mail::extend('firma_broken_primary', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    throw new TransportException('Simulated primary outage');
                }

                public function __toString(): string
                {
                    return 'firma_broken_primary://local';
                }
            };
        });

        Mail::extend('firma_working_backup', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    $original = $message->getOriginalMessage();
                    if ($original instanceof Email) {
                        FirmaExternaPublicoTest::$capturedEmails[] = $original;
                    }
                }

                public function __toString(): string
                {
                    return 'firma_working_backup://local';
                }
            };
        });

        Config::set('mail.mailers.firma_primario', [
            'transport' => 'firma_broken_primary',
            'from' => ['address' => 'informacion@disajcali.gov.co', 'name' => 'SIRIS SES'],
            'force_from' => true,
        ]);
        Config::set('mail.mailers.firma_respaldo', [
            'transport' => 'firma_working_backup',
            'from' => ['address' => 'siriscali@cendoj.ramajudicial.gov.co', 'name' => 'SIRIS Office 365'],
            'force_from' => true,
        ]);

        $mockRouter = $this->createPartialMock(MultiAccountMailService::class, ['resolveMailerOrder']);
        $mockRouter->method('resolveMailerOrder')->willReturn([
            [
                'mailer' => 'firma_primario',
                'cuenta' => null,
                'proveedor' => 'amazon_ses',
                'from_address' => 'informacion@disajcali.gov.co',
                'from_name' => 'SIRIS SES',
            ],
            [
                'mailer' => 'firma_respaldo',
                'cuenta' => null,
                'proveedor' => 'office365',
                'from_address' => 'siriscali@cendoj.ramajudicial.gov.co',
                'from_name' => 'SIRIS Office 365',
            ],
        ]);
        $this->app->instance(MultiAccountMailService::class, $mockRouter);

        $this->get($urlCompleta)->assertOk();

        $firmaBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

        $resp = $this->put('/firma/documento/soporte/' . $soporte->id, [
            'disposicion' => 5,
            'conocimiento_tec' => 5,
            'tiempo_aten' => 5,
            'avance_caso' => 5,
            'observacion_cliente' => 'Excelente atención y solución oportuna',
            'firma' => $firmaBase64,
        ]);

        $resp->assertRedirect('/');
        $resp->assertSessionHas('success');

        $actualizado = $soporte->fresh();
        $this->assertSame('CERRADO', $actualizado->estado_soporte);
        $this->assertSame('Excelente atención y solución oportuna', $actualizado->observacion_cliente);
        $this->assertSame($firmaBase64, $actualizado->firma);

        $this->assertCount(1, self::$capturedEmails);
        $this->assertSame('siriscali@cendoj.ramajudicial.gov.co', self::$capturedEmails[0]->getFrom()[0]->getAddress());

        // Cualquier GET posterior sobre /firma/documento/soporte/47010 informa limpiamente que ya está cerrado
        $getPostCierre = $this->get('/firma/documento/soporte/' . $soporte->id);
        $getPostCierre->assertRedirect('/');
        $getPostCierre->assertSessionHas('success');
    }
}
