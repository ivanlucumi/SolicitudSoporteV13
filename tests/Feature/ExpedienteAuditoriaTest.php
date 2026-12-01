<?php

namespace Tests\Feature;

use App\Models\EstadoExpediente;
use App\Models\EstadoExpedienteAuditoria;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExpedienteAuditoriaTest extends TestCase
{
    private User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('cedula')->nullable();
                $table->string('name')->default('Admin');
                $table->string('lastname')->nullable()->default('Expedientes');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('rol')->default('1');
                $table->string('tipo_rol')->nullable()->default('ADMINISTRADOR');
                $table->integer('cambiopassword')->default(1);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('estado_expedientes')) {
            Schema::create('estado_expedientes', function (Blueprint $table) {
                $table->id();
                $table->string('radicado', 50)->index();
                $table->string('ni', 30)->nullable()->index();
                $table->string('cedula_procesado', 20)->nullable()->index();
                $table->string('nombre_procesado')->nullable();
                $table->string('delito', 200)->nullable()->index();
                $table->string('sede', 50)->nullable()->index();
                $table->string('no_caja', 50)->nullable()->index();
                $table->string('almacenado_en', 50)->nullable();
                $table->string('cuadernos', 255)->nullable();
                $table->string('folios', 255)->nullable();
                $table->string('tipo_expediente', 100)->nullable();
                $table->string('fecha_digitalizado', 50)->nullable();
                $table->string('asunto_archivo', 200)->nullable();
                $table->string('fecha_archivo', 50)->nullable();
                $table->text('observaciones')->nullable();
                $table->string('estado', 50)->default('DISPONIBLE')->index();
                $table->unsignedBigInteger('expediente_padre_id')->nullable()->index();
                $table->timestamp('fecha_unificacion')->nullable();
                $table->string('unificado_por', 200)->nullable();
                $table->string('creado_por', 255)->nullable();
                $table->unsignedBigInteger('creado_por_id')->nullable()->index();
                $table->string('editado_por', 255)->nullable();
                $table->unsignedBigInteger('editado_por_id')->nullable()->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('estado_expedientes_auditoria')) {
            Schema::create('estado_expedientes_auditoria', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('expediente_id')->index();
                $table->string('radicado', 100)->nullable()->index();
                $table->string('accion', 50)->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('usuario_nombre', 255)->nullable();
                $table->longText('cambios')->nullable();
                $table->string('ip', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('despachos')) {
            Schema::create('despachos', function (Blueprint $table) {
                $table->string('codigoDespacho')->primary();
                $table->string('nombreDespacho');
                $table->string('estado')->nullable();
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

        $this->adminUser = User::firstOrCreate(
            ['email' => 'admin.expedientes@disajcali.gov.co'],
            [
                'name' => 'Carlos',
                'lastname' => 'Lucumi',
                'cedula' => '1144001122',
                'password' => Hash::make('ClaveSegura123!'),
                'rol' => '19',
                'tipo_rol' => 'ARCHIVO_EXPEDIENTES',
                'cambiopassword' => 1,
            ]
        );
    }

    public function test_creacion_de_expediente_registra_creador_y_auditoria_inicial(): void
    {
        $this->actingAs($this->adminUser);

        $payload = [
            'radicado' => '76001600019320210001299',
            'ni' => '10425',
            'cedula_procesado' => '14223344',
            'nombre_procesado' => 'Juan Perez Gomez',
            'delito' => 'HURTO CALIFICADO',
            'sede' => 'ARCHIVO CENTRAL',
            'almacenado_en' => 'CAJA',
            'no_caja' => 'C-1024',
            'cuadernos' => '1',
            'folios' => '150',
            'tipo_expediente' => 'ORDINARIO',
            'asunto_archivo' => 'DEFINITIVO',
            'fecha_archivo' => '2026-11-17',
            'observaciones' => 'Expediente nuevo de prueba para auditoria',
        ];

        $resp = $this->post(route('expediente.save.expediente'), $payload);
        $resp->assertRedirect();
        $resp->assertSessionHas('success');

        $expediente = EstadoExpediente::where('radicado', '76001600019320210001299')->firstOrFail();
        $this->assertSame('Carlos Lucumi', $expediente->creado_por);
        $this->assertSame($this->adminUser->id, $expediente->creado_por_id);

        // Validar registro en estado_expedientes_auditoria
        $auditoria = EstadoExpedienteAuditoria::where('expediente_id', $expediente->id)->firstOrFail();
        $this->assertSame('CREACION', $auditoria->accion);
        $this->assertSame($this->adminUser->id, $auditoria->user_id);
        $this->assertSame('Carlos Lucumi', $auditoria->usuario_nombre);
        $this->assertIsArray($auditoria->cambios);
        $this->assertSame('76001600019320210001299', $auditoria->cambios['radicado']['nuevo'] ?? null);
    }

    public function test_edicion_de_expediente_registra_editor_y_diferencias_en_auditoria(): void
    {
        $this->actingAs($this->adminUser);

        $expediente = EstadoExpediente::create([
            'radicado' => '76001600019320210001300',
            'ni' => '10426',
            'cedula_procesado' => '94001122',
            'nombre_procesado' => 'Pedro Garcia',
            'delito' => 'ESTAFA',
            'sede' => 'ARCHIVO CENTRAL',
            'almacenado_en' => 'CAJA',
            'no_caja' => 'C-500',
            'cuadernos' => '2',
            'folios' => '300',
            'tipo_expediente' => 'ORDINARIO',
            'asunto_archivo' => 'ARCHIVO',
            'fecha_archivo' => '2026-11-10',
            'observaciones' => 'Registro original previo',
            'creado_por' => 'Usuario Inicial',
            'creado_por_id' => 999,
            'estado' => 'DISPONIBLE',
        ]);

        $otroUsuario = User::create([
            'name' => 'Maria',
            'lastname' => 'Gomez',
            'email' => 'maria.gomez@disajcali.gov.co',
            'password' => Hash::make('MariaPass123!'),
            'rol' => '19',
            'tipo_rol' => 'ARCHIVO_EXPEDIENTES',
            'cambiopassword' => 1,
        ]);

        $this->actingAs($otroUsuario);

        $payloadUpdate = [
            'radicado' => '76001600019320210001300',
            'ni' => '10426',
            'cedula_procesado' => '94001122',
            'nombre_procesado' => 'Pedro Garcia Modificado',
            'delito' => 'ESTAFA AGRAVADA',
            'sede' => 'BRITILANA',
            'almacenado_en' => 'CAJA',
            'no_caja' => 'C-501',
            'cuadernos' => '3',
            'folios' => '350',
            'tipo_expediente' => 'ORDINARIO',
            'asunto_archivo' => 'ARCHIVO',
            'fecha_archivo' => '2026-11-15',
            'observaciones' => 'Se corrigio sede y delito',
        ];

        $resp = $this->put(route('expediente.actualizar.expediente', $expediente->id), $payloadUpdate);
        $resp->assertRedirect(route('expediente.registrar.expediente'));
        $resp->assertSessionHas('success');

        $actualizado = $expediente->fresh();
        $this->assertSame('Usuario Inicial', $actualizado->creado_por);
        $this->assertSame('Maria Gomez', $actualizado->editado_por);
        $this->assertSame($otroUsuario->id, $actualizado->editado_por_id);
        $this->assertSame('BRITILANA', $actualizado->sede);

        // Validar registro en tabla de auditoría con la diferencia de campos
        $auditoria = EstadoExpedienteAuditoria::where('expediente_id', $expediente->id)
            ->where('accion', 'EDICION')
            ->latest('id')
            ->firstOrFail();

        $this->assertSame($otroUsuario->id, $auditoria->user_id);
        $this->assertSame('Maria Gomez', $auditoria->usuario_nombre);
        $this->assertIsArray($auditoria->cambios);

        // Campos modificados deben contener 'anterior' y 'nuevo'
        $this->assertSame('ARCHIVO CENTRAL', $auditoria->cambios['sede']['anterior']);
        $this->assertSame('BRITILANA', $auditoria->cambios['sede']['nuevo']);

        $this->assertSame('ESTAFA', $auditoria->cambios['delito']['anterior']);
        $this->assertSame('ESTAFA AGRAVADA', $auditoria->cambios['delito']['nuevo']);

        $this->assertSame('C-500', $auditoria->cambios['no_caja']['anterior']);
        $this->assertSame('C-501', $auditoria->cambios['no_caja']['nuevo']);
    }

    public function test_edicion_sin_cambios_no_genera_registros_de_auditoria_redundantes(): void
    {
        $this->actingAs($this->adminUser);

        $expediente = EstadoExpediente::create([
            'radicado' => '76001600019320210001400',
            'ni' => '10427',
            'cedula_procesado' => '94001199',
            'nombre_procesado' => 'Luis Sanchez',
            'delito' => 'HURTO',
            'sede' => 'BRITILANA',
            'almacenado_en' => 'CAJA',
            'no_caja' => 'C-600',
            'cuadernos' => '1',
            'folios' => '100',
            'tipo_expediente' => 'ORDINARIO',
            'asunto_archivo' => 'DEFINITIVO',
            'fecha_archivo' => '2026-11-10',
            'observaciones' => 'Sin observaciones',
            'creado_por' => 'Carlos Lucumi',
            'creado_por_id' => $this->adminUser->id,
            'estado' => 'DISPONIBLE',
        ]);

        $payloadSinCambios = [
            'radicado' => '76001600019320210001400',
            'ni' => '10427',
            'cedula_procesado' => '94001199',
            'nombre_procesado' => 'Luis Sanchez',
            'delito' => 'HURTO',
            'sede' => 'BRITILANA',
            'almacenado_en' => 'CAJA',
            'no_caja' => 'C-600',
            'cuadernos' => '1',
            'folios' => '100',
            'tipo_expediente' => 'ORDINARIO',
            'asunto_archivo' => 'DEFINITIVO',
            'fecha_archivo' => '2026-11-10',
            'observaciones' => 'Sin observaciones',
        ];

        $conteoInicial = EstadoExpedienteAuditoria::where('expediente_id', $expediente->id)->count();

        $resp = $this->put(route('expediente.actualizar.expediente', $expediente->id), $payloadSinCambios);
        $resp->assertRedirect(route('expediente.registrar.expediente'));

        $conteoFinal = EstadoExpedienteAuditoria::where('expediente_id', $expediente->id)->count();
        $this->assertSame($conteoInicial, $conteoFinal, 'No deben insertarse registros de auditoría si ningún campo cambió.');
    }

    public function test_vista_editar_expediente_carga_relacion_de_auditorias(): void
    {
        $this->actingAs($this->adminUser);

        $expediente = EstadoExpediente::create([
            'radicado' => '76001600019320210001500',
            'ni' => '10428',
            'cedula_procesado' => '94001200',
            'nombre_procesado' => 'Ana Martinez',
            'delito' => 'LESIONES PERSONALES',
            'sede' => 'ARCHIVO CENTRAL',
            'almacenado_en' => 'CAJA',
            'no_caja' => 'C-700',
            'cuadernos' => '1',
            'folios' => '50',
            'tipo_expediente' => 'ORDINARIO',
            'observaciones' => 'Prueba de vista',
            'creado_por' => 'Carlos Lucumi',
            'creado_por_id' => $this->adminUser->id,
            'editado_por' => 'Maria Gomez',
            'estado' => 'DISPONIBLE',
        ]);

        $expediente->registrarAuditoria('EDICION', [
            'sede' => ['anterior' => 'BRITILANA', 'nuevo' => 'ARCHIVO CENTRAL'],
        ], $this->adminUser);

        $vista = $this->get(route('expediente.editar.expediente', $expediente->id));
        $vista->assertOk();
        $vista->assertSee('Creado Por');
        $vista->assertSee('Carlos Lucumi');
        $vista->assertSee('Última Edición Por');
        $vista->assertSee('Maria Gomez');
        $vista->assertSee('Trazabilidad de Cambios');
        $vista->assertSee('BRITILANA');
        $vista->assertSee('ARCHIVO CENTRAL');
    }
}
