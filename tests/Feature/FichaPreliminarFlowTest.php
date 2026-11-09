<?php

namespace Tests\Feature;

use App\Models\FichaPreliminar;
use App\Models\RegistroCorreo;
use App\Models\Despacho;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Services\TelegramService;
use Tests\TestCase;

class FichaPreliminarFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Crear tablas mínimas en SQLite :memory:
        if (!Schema::hasTable('ficha_preliminar')) {
            Schema::create('ficha_preliminar', function (Blueprint $table) {
                $table->id();
                $table->string('numero_radicado_proceso', 50)->nullable();
                $table->string('procesado', 150)->nullable();
                $table->string('cedula_procesado', 50)->nullable();
                $table->string('tipo_solicitud', 100)->nullable();
                $table->text('url_expediente')->nullable();
                $table->string('anexos')->nullable();
                $table->string('escrito_acusacion')->nullable();
                $table->string('email_notificacion', 150)->nullable();
                $table->string('telefono', 50)->nullable();
                $table->string('despacho_remite')->nullable();
                $table->string('quien_solicita', 150)->nullable();
                $table->string('cedula_quien_solicita', 50)->nullable();
                $table->string('seguimiento', 50)->nullable();
                $table->string('ip', 50)->nullable();
                $table->unsignedBigInteger('id_usuario_atiende')->nullable();
                $table->unsignedBigInteger('id_usuario_cambia_solicitud')->nullable();
                $table->dateTime('fecha_solicitud')->nullable();
                $table->dateTime('fecha_solucion')->nullable();
                $table->dateTime('fecha_cambio_tipo_solicitud')->nullable();
                $table->text('observaciones')->nullable();
                $table->string('acta_reparto')->nullable();
                $table->unsignedBigInteger('id_despacho_reparto')->nullable();
                $table->string('despacho_reparto')->nullable();
                $table->text('observaciones_reparto')->nullable();
                $table->dateTime('fecha_reparto')->nullable();
                $table->string('anexo_sas')->nullable();
                $table->string('acta_reparto_sas')->nullable();
                $table->text('despacho_turno')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('registro_correos')) {
            Schema::create('registro_correos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ficha_id')->nullable()->index();
                $table->string('vista')->nullable();
                $table->text('datos_json')->nullable();
                $table->string('destinatario')->nullable();
                $table->string('con_copia')->nullable();
                $table->string('asunto')->nullable();
                $table->text('adjuntos_json')->nullable();
                $table->string('estado')->default('PENDIENTE')->index();
                $table->integer('intentos')->default(0);
                $table->text('mensaje_error')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('despachos')) {
            Schema::create('despachos', function (Blueprint $table) {
                $table->id();
                $table->string('nombreDespacho')->nullable();
                $table->string('correoD')->nullable();
                $table->boolean('notificacion_ficha_remision')->default(false);
                $table->timestamps();
            });
        }

        // Bypasear regla captcha para entornos de pruebas automatizadas
        Validator::extend('captcha', fn() => true);

        // Configurar disco fake para fichapreliminar
        Storage::fake('fichapreliminar');
    }

    protected function tearDown(): void
    {
        TelegramService::$telegramSender = null;
        parent::tearDown();
    }

    /**
     * Test 1: La vista del formulario contiene el nuevo modal institucional de resultado.
     */
    public function test_vista_formulario_contiene_modal_resultado_y_componentes(): void
    {
        $response = $this->get('/solicitud/ficha/preliminar');

        $response->assertStatus(200);
        $response->assertSee('modalResultadoSolicitud');
        $response->assertSee('resRadicado');
        $response->assertSee('resSeguimiento');
        $response->assertSee('contenedorEstadoCorreo');
        $response->assertSee('btnCopiarSeguimiento');
    }

    /**
     * Test 2: Validación AJAX falla si faltan campos requeridos y devuelve JSON 422.
     */
    public function test_validacion_falla_si_faltan_campos_en_ajax(): void
    {
        $response = $this->postJson('/solicitud/ficha/preliminar/save', []);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
        $response->assertJsonStructure(['errors' => ['numero_radicado_proceso', 'procesado', 'tipo_solicitud']]);
    }

    /**
     * Test 3: El registro en Base de Datos se guarda primero y retorna JSON inmediato para el modal.
     */
    public function test_registro_en_base_de_datos_se_realiza_primero_y_retorna_datos_para_el_modal(): void
    {
        $radicado23 = '76001600019320260012300';
        $file = UploadedFile::fake()->create('solicitud.pdf', 500, 'application/pdf');

        $payload = [
            'numero_radicado_proceso' => $radicado23,
            'procesado'               => 'JUAN PEREZ TEST',
            'cedula_procesado'        => '1144123456',
            'tipo_solicitud'          => 'AUDIENCIA PRELIMINAR',
            'telefono'                => '3001234567',
            'email_notificacion'      => 'solicitante@test.com',
            'quien_solicita'          => 'ABOGADO DEFENSOR TEST',
            'cedula_quien_solicita'   => '987654321',
            'captcha'                 => '1234',
            'anexos'                  => $file,
        ];

        $response = $this->postJson('/solicitud/ficha/preliminar/save', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success'                 => true,
            'numero_radicado_proceso' => $radicado23,
            'email_notificacion'      => 'solicitante@test.com',
            'procesado'               => 'JUAN PEREZ TEST',
        ]);

        $responseData = $response->json();
        $this->assertNotEmpty($responseData['seguimiento']);
        $this->assertEquals(12, strlen($responseData['seguimiento']));
        $this->assertNotEmpty($responseData['id']);

        // Verificar que quedó efectivamente registrado en la base de datos
        $this->assertDatabaseHas('ficha_preliminar', [
            'id'                      => $responseData['id'],
            'numero_radicado_proceso' => $radicado23,
            'seguimiento'             => $responseData['seguimiento'],
        ]);

        // Verificar que los correos quedaron encolados en estado PENDIENTE
        $this->assertDatabaseHas('registro_correos', [
            'ficha_id' => $responseData['id'],
            'estado'   => 'PENDIENTE',
        ]);
    }

    /**
     * Test 4: La ruta de envío de correos previene IDOR validando el código de seguimiento.
     */
    public function test_enviar_notificacion_valida_idor_con_codigo_seguimiento(): void
    {
        $ficha = FichaPreliminar::create([
            'numero_radicado_proceso' => '76001600019320260099900',
            'procesado'               => 'PRUEBA IDOR',
            'cedula_procesado'        => '12345',
            'tipo_solicitud'          => 'AUDIENCIA PRELIMINAR',
            'anexos'                  => 'prueba.pdf',
            'email_notificacion'      => 'idor@test.com',
            'telefono'                => '3001234567',
            'despacho_remite'         => 'Solicitud Externa',
            'quien_solicita'          => 'Solicitante',
            'cedula_quien_solicita'   => '12345',
            'seguimiento'             => 'TOKENVALIDO12',
            'fecha_solicitud'         => now(),
        ]);

        // Intentar con un código de seguimiento inválido
        $response = $this->postJson("/solicitud/ficha/preliminar/{$ficha->id}/enviar-notificacion", [
            'seguimiento' => 'HACKER_CODE',
        ]);

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'estado'  => 'NO_AUTORIZADO',
        ]);
    }

    /**
     * Test 5: Envío de notificación exitoso cuando el servidor de correo responde correctamente.
     */
    public function test_enviar_notificacion_envia_exitosamente_cuando_correo_funciona(): void
    {
        Mail::fake();

        $ficha = FichaPreliminar::create([
            'numero_radicado_proceso' => '76001600019320260055500',
            'procesado'               => 'PROCESADO OK',
            'cedula_procesado'        => '55555',
            'tipo_solicitud'          => 'AUDIENCIA PRELIMINAR',
            'anexos'                  => 'prueba_ok.pdf',
            'email_notificacion'      => 'usuario.ok@test.com',
            'telefono'                => '3001234567',
            'despacho_remite'         => 'Solicitud Externa',
            'quien_solicita'          => 'Abogado Ok',
            'cedula_quien_solicita'   => '55555',
            'seguimiento'             => 'SEGUIMIENTOOK',
            'fecha_solicitud'         => now(),
        ]);

        // Crear registro en cola para esta ficha
        RegistroCorreo::create([
            'ficha_id'     => $ficha->id,
            'vista'        => 'emails/fichas/CorreoFicha',
            'datos_json'   => json_encode($ficha->toArray()),
            'destinatario' => 'usuario.ok@test.com',
            'asunto'       => 'TEST ENVIO OK',
            'estado'       => 'PENDIENTE',
            'intentos'     => 0,
        ]);

        $response = $this->postJson("/solicitud/ficha/preliminar/{$ficha->id}/enviar-notificacion", [
            'seguimiento' => 'SEGUIMIENTOOK',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success'        => true,
            'estado'         => 'ENVIADO',
            'total_enviados' => 1,
            'total_fallidos' => 0,
        ]);

        $this->assertDatabaseHas('registro_correos', [
            'ficha_id' => $ficha->id,
            'estado'   => 'ENVIADO',
        ]);
    }

    /**
     * Test 6: Manejo de error en hosting compartido (tiempo agotado o fallo SMTP):
     * La solicitud en base de datos NO se pierde ni se borra, y el estado de fallo se informa claramente.
     */
    public function test_enviar_notificacion_maneja_error_en_hosting_compartido_sin_afectar_la_base_de_datos(): void
    {
        // Forzar error simulando fallo en Mail::send
        Mail::shouldReceive('send')->andThrow(new \Exception('Timeout de conexión SMTP en hosting compartido'));

        $ficha = FichaPreliminar::create([
            'numero_radicado_proceso' => '76001600019320260077700',
            'procesado'               => 'PROCESADO ERROR',
            'cedula_procesado'        => '77777',
            'tipo_solicitud'          => 'AUDIENCIA PRELIMINAR',
            'anexos'                  => 'prueba_err.pdf',
            'email_notificacion'      => 'usuario.err@test.com',
            'telefono'                => '3001234567',
            'despacho_remite'         => 'Solicitud Externa',
            'quien_solicita'          => 'Abogado Error',
            'cedula_quien_solicita'   => '77777',
            'seguimiento'             => 'SEGUIMIENTOERR',
            'fecha_solicitud'         => now(),
        ]);

        RegistroCorreo::create([
            'ficha_id'     => $ficha->id,
            'vista'        => 'emails/fichas/CorreoFicha',
            'datos_json'   => json_encode($ficha->toArray()),
            'destinatario' => 'usuario.err@test.com',
            'asunto'       => 'TEST ENVIO ERROR',
            'estado'       => 'PENDIENTE',
            'intentos'     => 0,
        ]);

        $response = $this->postJson("/solicitud/ficha/preliminar/{$ficha->id}/enviar-notificacion", [
            'seguimiento' => 'SEGUIMIENTOERR',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success'        => false,
            'estado'         => 'FALLIDO',
            'total_enviados' => 0,
            'total_fallidos' => 1,
        ]);

        // CRÍTICO: La FichaPreliminar en base de datos sigue existiendo intacta y segura
        $this->assertDatabaseHas('ficha_preliminar', [
            'id'                      => $ficha->id,
            'numero_radicado_proceso' => '76001600019320260077700',
            'seguimiento'             => 'SEGUIMIENTOERR',
        ]);

        // El registro de correo queda marcado con FALLIDO y el detalle del error para reintento
        $this->assertDatabaseHas('registro_correos', [
            'ficha_id' => $ficha->id,
            'estado'   => 'FALLIDO',
        ]);
    }

    /**
     * Test 7: Envío de notificación por Telegram después de notificar al usuario.
     */
    public function test_enviar_notificacion_envia_telegram_despues_de_notificar_al_usuario(): void
    {
        Mail::fake();

        $enviado = false;
        TelegramService::$telegramSender = function (array $params) use (&$enviado) {
            $enviado = true;
            return true;
        };

        $ficha = FichaPreliminar::create([
            'numero_radicado_proceso' => '76001600019320260011100',
            'procesado'               => 'PROCESADO TELEGRAM OK',
            'cedula_procesado'        => '11111',
            'tipo_solicitud'          => 'AUDIENCIA GARANTIAS ACTOS URGENTES',
            'anexos'                  => 'prueba_tg.pdf',
            'email_notificacion'      => 'usuario.tg@test.com',
            'telefono'                => '3001234567',
            'despacho_remite'         => 'Solicitud Externa',
            'quien_solicita'          => 'Fiscal Urgencias',
            'cedula_quien_solicita'   => '11111',
            'seguimiento'             => 'SEGUIMIENTOTG',
            'fecha_solicitud'         => now(),
        ]);

        $response = $this->postJson("/solicitud/ficha/preliminar/{$ficha->id}/enviar-notificacion", [
            'seguimiento' => 'SEGUIMIENTOTG',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success'  => true,
            'telegram' => [
                'success' => true,
                'estado'  => 'ENVIADO',
            ],
        ]);
        $this->assertTrue($enviado);
    }

    /**
     * Test 8: En caso de no llegar en el primer intento, reintenta y logra entregar exitosamente.
     */
    public function test_enviar_telegram_reintenta_en_caso_de_fallo_inicial_y_logra_entregar(): void
    {
        Mail::fake();

        $intentos = 0;
        TelegramService::$telegramSender = function (array $params) use (&$intentos) {
            $intentos++;
            if ($intentos === 1) {
                throw new \Exception('Telegram 429 Too Many Requests temporal');
            }
            return true;
        };

        $ficha = FichaPreliminar::create([
            'numero_radicado_proceso' => '76001600019320260022200',
            'procesado'               => 'PROCESADO REINTENTO TG',
            'cedula_procesado'        => '22222',
            'tipo_solicitud'          => 'AUDIENCIA GARANTIAS ACTOS URGENTES',
            'anexos'                  => 'prueba_reintento.pdf',
            'email_notificacion'      => 'usuario.reintento@test.com',
            'telefono'                => '3001234567',
            'despacho_remite'         => 'Solicitud Externa',
            'quien_solicita'          => 'Fiscal Reintento',
            'cedula_quien_solicita'   => '22222',
            'seguimiento'             => 'SEGUIMIENTORE',
            'fecha_solicitud'         => now(),
        ]);

        $response = $this->postJson("/solicitud/ficha/preliminar/{$ficha->id}/enviar-notificacion", [
            'seguimiento' => 'SEGUIMIENTORE',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success'  => true,
            'telegram' => [
                'success'  => true,
                'estado'   => 'ENVIADO',
                'intentos' => 2,
            ],
        ]);
        $this->assertEquals(2, $intentos);
    }

    /**
     * Test 9: Si fallan todos los intentos inmediatos, se encola en registro_correos para reintento automático
     * y el proceso programado en hosting compartido lo puede reintentar y entregar.
     */
    public function test_enviar_telegram_si_fallan_todos_los_intentos_lo_encola_para_reintento_automatico(): void
    {
        Mail::fake();

        // Simular que Telegram falla los 3 intentos inmediatos
        $intentos = 0;
        TelegramService::$telegramSender = function (array $params) use (&$intentos) {
            $intentos++;
            throw new \Exception('Timeout de red conectando a api.telegram.org');
        };

        $ficha = FichaPreliminar::create([
            'numero_radicado_proceso' => '76001600019320260033300',
            'procesado'               => 'PROCESADO COLA TG',
            'cedula_procesado'        => '33333',
            'tipo_solicitud'          => 'AUDIENCIA GARANTIAS ACTOS URGENTES',
            'anexos'                  => 'prueba_cola.pdf',
            'email_notificacion'      => 'usuario.cola@test.com',
            'telefono'                => '3001234567',
            'despacho_remite'         => 'Solicitud Externa',
            'quien_solicita'          => 'Fiscal Cola',
            'cedula_quien_solicita'   => '33333',
            'seguimiento'             => 'SEGUIMIENTOCOL',
            'fecha_solicitud'         => now(),
        ]);

        $response = $this->postJson("/solicitud/ficha/preliminar/{$ficha->id}/enviar-notificacion", [
            'seguimiento' => 'SEGUIMIENTOCOL',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'telegram' => [
                'success'  => false,
                'estado'   => 'REINTENTANDO',
                'intentos' => 3,
            ],
        ]);

        // Verificar que quedó registrado en la tabla de cola para ser reintentado por el cron del hosting
        $this->assertDatabaseHas('registro_correos', [
            'ficha_id' => $ficha->id,
            'estado'   => 'FALLIDO',
        ]);

        $registroTg = RegistroCorreo::where('ficha_id', $ficha->id)
            ->where('destinatario', 'LIKE', 'telegram:%')
            ->first();

        $this->assertNotNull($registroTg);
        $this->assertEquals(3, $registroTg->intentos);

        // Ahora simular que el cron correos:procesar-cola reintenta cuando Telegram se recupera
        TelegramService::$telegramSender = function (array $params) {
            return true;
        };

        $resultadoReintento = \App\Services\CorreoService::enviarDesdeRegistro($registroTg);
        $this->assertTrue($resultadoReintento);

        $this->assertDatabaseHas('registro_correos', [
            'id'     => $registroTg->id,
            'estado' => 'ENVIADO',
        ]);
    }
}
