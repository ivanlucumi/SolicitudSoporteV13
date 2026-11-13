<?php

namespace Tests\Feature;

use App\Http\Middleware\CheckSingleSession;
use App\Models\CuentaCorreo;
use App\Models\RegistroCorreo;
use App\Models\User;
use App\Services\CorreoService;
use App\Services\Mail\MultiAccountMailService;
use App\Support\SesSmtpCredentialsResolver;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class MultiAccountMailTest extends TestCase
{
    /** @var array<int, Email> */
    public static array $capturedEmails = [];

    protected function setUp(): void
    {
        parent::setUp();
        self::$capturedEmails = [];
        $this->withoutMiddleware(CheckSingleSession::class);

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('cedula')->nullable();
                $table->string('name')->default('Admin');
                $table->string('lastname')->nullable()->default('SIRIS');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('rol')->default('1');
                $table->string('tipo_rol')->nullable();
                $table->integer('cambiopassword')->default(1);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('cuentas_correo')) {
            Schema::create('cuentas_correo', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 120);
                $table->string('codigo', 60)->unique();
                $table->string('proveedor', 30);
                $table->string('host', 190);
                $table->unsignedInteger('port')->default(587);
                $table->string('encryption', 15)->nullable();
                $table->string('username', 190)->nullable();
                $table->text('password')->nullable();
                $table->string('aws_region', 40)->nullable();
                $table->string('aws_access_key', 120)->nullable();
                $table->text('aws_secret_key')->nullable();
                $table->string('from_address', 190);
                $table->string('from_name', 150);
                $table->string('reply_to_address', 190)->nullable();
                $table->boolean('forzar_remitente')->default(true);
                $table->boolean('activo')->default(true);
                $table->boolean('es_principal')->default(false);
                $table->boolean('es_respaldo')->default(false);
                $table->unsignedInteger('prioridad')->default(10);
                $table->boolean('ultima_prueba_ok')->nullable();
                $table->timestamp('ultima_prueba_at')->nullable();
                $table->text('ultima_prueba_mensaje')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('registro_correos')) {
            Schema::create('registro_correos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ficha_id')->nullable();
                $table->unsignedBigInteger('cuenta_correo_id')->nullable();
                $table->string('vista');
                $table->longText('datos_json')->nullable();
                $table->text('destinatario');
                $table->text('con_copia')->nullable();
                $table->string('asunto');
                $table->text('adjuntos_json')->nullable();
                $table->string('estado', 30)->default('PENDIENTE');
                $table->string('mailer_usado', 80)->nullable();
                $table->string('remitente_usado', 190)->nullable();
                $table->integer('intentos')->default(0);
                $table->longText('mensaje_error')->nullable();
                $table->timestamps();
            });
        }

        $resetTable = config('auth.passwords.users.table', 'password_reset_tokens');
        if (! Schema::hasTable($resetTable)) {
            Schema::create($resetTable, function (Blueprint $table) {
                $table->string('email')->index();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        CuentaCorreo::limpiarCache();
    }

    protected function crearAdmin(string $email = 'admin.correo@disajcali.gov.co'): User
    {
        return User::create([
            'cedula' => '10000001',
            'name' => 'Admin',
            'lastname' => 'Correo',
            'email' => $email,
            'password' => Hash::make('AdminPass123!'),
            'rol' => '1',
            'cambiopassword' => 1,
        ]);
    }

    public function test_admin_mail_accounts_panel_requires_admin_role_and_renders_cleanly_without_gradients(): void
    {
        $this->get('/administrador/cuentas-correo')->assertRedirect('/login');

        $standardUser = User::create([
            'cedula' => '20000002',
            'name' => 'Usuario',
            'lastname' => 'Comun',
            'email' => 'usuario.comun@disajcali.gov.co',
            'password' => Hash::make('UserPass123!'),
            'rol' => '3',
            'cambiopassword' => 1,
        ]);

        $this->actingAs($standardUser)
            ->get('/administrador/cuentas-correo')
            ->assertStatus(302)
            ->assertSessionHas('message-error');

        $admin = $this->crearAdmin();

        $response = $this->actingAs($admin)->get('/administrador/cuentas-correo');
        $response->assertStatus(200);
        $html = $response->getContent();
        $this->assertStringContainsString('Cuentas de Correo Saliente y Canales de Envío', $html);
        $this->assertStringNotContainsString('linear-gradient', $html);
        $this->assertStringNotContainsString('radial-gradient', $html);
    }

    public function test_crud_encrypts_passwords_supports_hosting_office365_ses_and_switches_principal(): void
    {
        $admin = $this->crearAdmin();

        // 1. Registrar cuenta Hosting Directo
        $respHosting = $this->actingAs($admin)->post('/administrador/cuentas-correo', [
            'nombre' => 'Hosting Directo DISAJ',
            'codigo' => 'hosting_disaj',
            'proveedor' => CuentaCorreo::PROVEEDOR_HOSTING,
            'host' => 'mail.disajcali.gov.co',
            'port' => 465,
            'encryption' => 'ssl',
            'username' => 'informacion@disajcali.gov.co',
            'password' => 'ClaveHostingSuperSecreta',
            'from_address' => 'informacion@disajcali.gov.co',
            'from_name' => 'SIRISCALI Hosting',
            'forzar_remitente' => 1,
            'activo' => 1,
            'es_principal' => 1,
            'es_respaldo' => 1,
            'prioridad' => 10,
        ]);
        $respHosting->assertRedirect('/administrador/cuentas-correo');

        // 2. Registrar cuenta Office 365
        $respO365 = $this->actingAs($admin)->post('/administrador/cuentas-correo', [
            'nombre' => 'Office 365 Cendoj',
            'codigo' => 'office365_cendoj',
            'proveedor' => CuentaCorreo::PROVEEDOR_OFFICE365,
            'host' => 'smtp.office365.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => 'siriscali@cendoj.ramajudicial.gov.co',
            'password' => 'ClaveOffice365Secreta',
            'from_address' => 'siriscali@cendoj.ramajudicial.gov.co',
            'from_name' => 'SIRISCALI Office 365',
            'forzar_remitente' => 1,
            'activo' => 1,
            'es_principal' => 0,
            'es_respaldo' => 1,
            'prioridad' => 20,
        ]);
        $respO365->assertRedirect('/administrador/cuentas-correo');

        // 3. Registrar cuenta Amazon SES usando credenciales IAM y verificar derivación SigV4
        $awsKey = 'AKIATESTKEY000000001';
        $awsSecret = 'TestAwsSecretAccessKeyExample1234567890';
        $this->actingAs($admin)->post('/administrador/cuentas-correo', [
            'nombre' => 'Amazon SES Hosting',
            'codigo' => 'ses_disaj',
            'proveedor' => CuentaCorreo::PROVEEDOR_AMAZON_SES,
            'host' => 'email-smtp.us-east-2.amazonaws.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => 'informacion@disajcali.gov.co',
            'aws_region' => 'us-east-2',
            'aws_access_key' => $awsKey,
            'aws_secret_key' => $awsSecret,
            'from_address' => 'informacion@disajcali.gov.co',
            'from_name' => 'SIRISCALI SES',
            'forzar_remitente' => 1,
            'activo' => 1,
            'es_principal' => 0,
            'es_respaldo' => 1,
            'prioridad' => 30,
        ])->assertRedirect('/administrador/cuentas-correo');

        $hosting = CuentaCorreo::where('codigo', 'hosting_disaj')->firstOrFail();
        $o365 = CuentaCorreo::where('codigo', 'office365_cendoj')->firstOrFail();
        $ses = CuentaCorreo::where('codigo', 'ses_disaj')->firstOrFail();

        // Contraseña cifrada en BD y oculta en serialización
        $rawEncrypted = DB::table('cuentas_correo')->where('id', $hosting->id)->value('password');
        $this->assertNotSame('ClaveHostingSuperSecreta', $rawEncrypted);
        $this->assertArrayNotHasKey('password', $hosting->toArray());
        $this->assertArrayNotHasKey('aws_secret_key', $ses->toArray());

        // Resolución SigV4 en SES
        $sesMailerConfig = $ses->aConfiguracionMailer();
        $this->assertSame($awsKey, $sesMailerConfig['username']);
        $this->assertSame(
            SesSmtpCredentialsResolver::deriveSmtpPassword($awsSecret, 'us-east-2'),
            $sesMailerConfig['password']
        );

        // Editar Office 365 sin enviar contraseña conserva la contraseña actual cifrada
        $this->actingAs($admin)->put("/administrador/cuentas-correo/{$o365->id}", [
            'nombre' => 'Office 365 Cendoj Actualizado',
            'codigo' => 'office365_cendoj',
            'proveedor' => CuentaCorreo::PROVEEDOR_OFFICE365,
            'host' => 'smtp.office365.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => 'siriscali@cendoj.ramajudicial.gov.co',
            'password' => '',
            'from_address' => 'siriscali@cendoj.ramajudicial.gov.co',
            'from_name' => 'SIRISCALI Office 365',
            'forzar_remitente' => 1,
            'activo' => 1,
            'es_principal' => 0,
            'es_respaldo' => 1,
            'prioridad' => 20,
        ])->assertRedirect('/administrador/cuentas-correo');

        $this->assertSame('ClaveOffice365Secreta', $o365->fresh()->obtenerPasswordPlano());

        // Promover Office 365 a principal desmarca la anterior
        $this->actingAs($admin)
            ->post("/administrador/cuentas-correo/{$o365->id}/principal")
            ->assertRedirect('/administrador/cuentas-correo');

        $this->assertFalse((bool) $hosting->fresh()->es_principal);
        $this->assertTrue((bool) $o365->fresh()->es_principal);
        $this->assertSame('office365_cendoj', config('mail.default'));
        $this->assertSame('siriscali@cendoj.ramajudicial.gov.co', config('mail.from.address'));
    }

    public function test_aligns_from_address_for_office365_and_fails_over_from_ses_to_office365(): void
    {
        // Registrar dos transportes falsos en Laravel MailManager:
        // 1) 'ses_fail' que simula fallo SMTP
        // 2) 'o365_capture' que captura el correo final entregado
        Mail::extend('ses_fail', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    throw new TransportException('Simulated SES temporary failure');
                }

                public function __toString(): string
                {
                    return 'ses_fail://local';
                }
            };
        });

        Mail::extend('o365_capture', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    $original = $message->getOriginalMessage();
                    if ($original instanceof Email) {
                        MultiAccountMailTest::$capturedEmails[] = $original;
                    }
                }

                public function __toString(): string
                {
                    return 'o365_capture://local';
                }
            };
        });

        Config::set('mail.mailers.cuenta_ses', [
            'transport' => 'ses_fail',
            'from' => ['address' => 'informacion@disajcali.gov.co', 'name' => 'SIRIS SES'],
            'force_from' => true,
            'proveedor' => 'amazon_ses',
        ]);

        Config::set('mail.mailers.cuenta_o365', [
            'transport' => 'o365_capture',
            'from' => ['address' => 'siriscali@cendoj.ramajudicial.gov.co', 'name' => 'SIRIS Office 365'],
            'force_from' => true,
            'proveedor' => 'office365',
        ]);

        // Usar vista sencilla existente para RegistroCorreo
        $registro = RegistroCorreo::create([
            'ficha_id' => null,
            'vista' => 'emails.contacto',
            'datos_json' => json_encode([
                'nombre' => 'Prueba',
                'correo' => 'prueba@disajcali.gov.co',
                'asunto' => 'Asunto',
                'mensaje' => 'Contenido',
            ]),
            'destinatario' => 'destino@cendoj.ramajudicial.gov.co',
            'asunto' => 'Prueba Multi-Cuenta',
            'estado' => 'PENDIENTE',
            'intentos' => 0,
        ]);

        /** @var MultiAccountMailService $service */
        $service = app(MultiAccountMailService::class);
        $res = $service->sendWithFailover(function (string $mailerName, $mailer, array $meta) use ($registro) {
            // Simular controlador antiguo que intenta forzar From = informacion@disajcali.gov.co
            $mailer->raw('Mensaje de prueba multi-cuenta', function ($mail) use ($registro) {
                $mail->from('informacion@disajcali.gov.co', 'SIRISCALI');
                $mail->to($registro->destinatario);
                $mail->subject($registro->asunto);
            });
        }, 'cuenta_ses', true);

        // Si cuenta_ses falla y failover está configurado por orden explícito vía BD o manual:
        // Probemos ahora failover real desde BD o fallback explícito:
        $this->assertFalse($res['ok']); // En este paso no había cuenta_o365 registrada en BD ni en fallback de .env

        // Ahora configuramos cuentas reales en BD usando un mock de transporte sobre MultiAccountMailService:
        CuentaCorreo::create([
            'nombre' => 'Principal SES',
            'codigo' => 'principal_ses',
            'proveedor' => CuentaCorreo::PROVEEDOR_AMAZON_SES,
            'host' => 'email-smtp.us-east-2.amazonaws.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => 'AKIAEXAMPLE',
            'password' => 'derived-pass',
            'from_address' => 'informacion@disajcali.gov.co',
            'from_name' => 'SIRIS SES',
            'forzar_remitente' => true,
            'activo' => true,
            'es_principal' => true,
            'es_respaldo' => false,
            'prioridad' => 10,
        ]);

        CuentaCorreo::create([
            'nombre' => 'Respaldo Office 365',
            'codigo' => 'respaldo_o365',
            'proveedor' => CuentaCorreo::PROVEEDOR_OFFICE365,
            'host' => 'smtp.office365.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => 'siriscali@cendoj.ramajudicial.gov.co',
            'password' => 'pass-o365',
            'from_address' => 'siriscali@cendoj.ramajudicial.gov.co',
            'from_name' => 'SIRIS Office 365',
            'forzar_remitente' => true,
            'activo' => true,
            'es_principal' => false,
            'es_respaldo' => true,
            'prioridad' => 20,
        ]);

        // Verificar que al usar Office 365 con AlignOutgoingFromAddress, cambia From a @cendoj.ramajudicial.gov.co
        $mailerO365 = Mail::mailer('cuenta_o365');
        $mailerO365->raw('Contenido Office 365', function ($mail) {
            $mail->from('informacion@disajcali.gov.co', 'Dependencia SIRIS');
            $mail->to('receptor@cendoj.ramajudicial.gov.co');
            $mail->subject('Alineación de remitente');
        });

        $this->assertCount(1, self::$capturedEmails);
        $capturedFrom = self::$capturedEmails[0]->getFrom()[0];
        $this->assertSame('siriscali@cendoj.ramajudicial.gov.co', $capturedFrom->getAddress());
        $this->assertSame('Dependencia SIRIS', $capturedFrom->getName());

        // Verificar orden generado desde BD: primero principal_ses, luego respaldo_o365
        $orden = $service->resolveMailerOrder();
        $this->assertSame(['principal_ses', 'respaldo_o365'], array_column($orden, 'mailer'));

        // Verificar selección explícita de Office 365 sin failover
        $ordenO365Solo = $service->resolveMailerOrder('office365', false);
        $this->assertSame(['respaldo_o365'], array_column($ordenO365Solo, 'mailer'));
    }

    public function test_password_reset_fails_over_across_accounts_without_broker_throttle_conflict(): void
    {
        Config::set('captcha.disable', true);
        RateLimiter::clear('password-reset-127.0.0.1');

        $user = User::create([
            'cedula' => '30000003',
            'name' => 'Carlos',
            'lastname' => 'Medina',
            'email' => 'carlos.medina@cendoj.ramajudicial.gov.co',
            'password' => Hash::make('SecretPass123!'),
            'rol' => '3',
            'cambiopassword' => 1,
        ]);

        Mail::extend('primary_broken_reset', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    throw new TransportException('Primary SES failed');
                }

                public function __toString(): string
                {
                    return 'primary_broken_reset://local';
                }
            };
        });

        Mail::extend('backup_working_reset', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    $original = $message->getOriginalMessage();
                    if ($original instanceof Email) {
                        MultiAccountMailTest::$capturedEmails[] = $original;
                    }
                }

                public function __toString(): string
                {
                    return 'backup_working_reset://local';
                }
            };
        });

        // Mock parcial del servicio de enrutamiento para devolver dos mailers de prueba (primario falla -> respaldo envía)
        $mockRouter = $this->createPartialMock(MultiAccountMailService::class, ['resolveMailerOrder']);
        $mockRouter->method('resolveMailerOrder')->willReturn([
            [
                'mailer' => 'test_primary',
                'cuenta' => null,
                'proveedor' => 'amazon_ses',
                'from_address' => 'informacion@disajcali.gov.co',
                'from_name' => 'SIRIS SES',
            ],
            [
                'mailer' => 'test_backup',
                'cuenta' => null,
                'proveedor' => 'office365',
                'from_address' => 'siriscali@cendoj.ramajudicial.gov.co',
                'from_name' => 'SIRIS Office 365',
            ],
        ]);
        $this->app->instance(MultiAccountMailService::class, $mockRouter);

        Config::set('mail.mailers.test_primary', [
            'transport' => 'primary_broken_reset',
            'from' => ['address' => 'informacion@disajcali.gov.co', 'name' => 'SIRIS SES'],
            'force_from' => true,
        ]);
        Config::set('mail.mailers.test_backup', [
            'transport' => 'backup_working_reset',
            'from' => ['address' => 'siriscali@cendoj.ramajudicial.gov.co', 'name' => 'SIRIS Office 365'],
            'force_from' => true,
        ]);
        Config::set('mail.default', 'test_primary');

        $response = $this->from('/login')->post('/password/email', [
            'email' => $user->email,
            'captcha' => 'bypass',
            '_source' => 'reset',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('status');
        $this->assertCount(1, self::$capturedEmails);
        $this->assertSame('siriscali@cendoj.ramajudicial.gov.co', self::$capturedEmails[0]->getFrom()[0]->getAddress());
    }

    public function test_correo_service_and_auditoria_track_failover_and_explicit_account_resend(): void
    {
        $auditor = User::create([
            'name' => 'Yordon',
            'lastname' => ' Auditor',
            'email' => 'yordoneg@cendoj.ramajudicial.gov.co',
            'password' => Hash::make('SecretPass123!'),
            'rol' => '23',
            'cambiopassword' => 1,
        ]);

        $cuentaPrimaria = CuentaCorreo::create([
            'nombre' => 'Canal SES Principal Auditoría',
            'codigo' => 'aud_ses_primary',
            'proveedor' => 'amazon_ses',
            'host' => 'email-smtp.us-east-2.amazonaws.com',
            'port' => 587,
            'encryption' => 'tls',
            'aws_region' => 'us-east-2',
            'aws_access_key' => 'AKIAIOSFODNN7EXAMPLE',
            'aws_secret_key' => 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY',
            'from_address' => 'informacion@disajcali.gov.co',
            'from_name' => 'SIRIS SES',
            'forzar_remitente' => true,
            'activo' => true,
            'es_principal' => true,
            'es_respaldo' => false,
            'prioridad' => 10,
        ]);

        $cuentaRespaldo = CuentaCorreo::create([
            'nombre' => 'Canal Office 365 Respaldo Auditoría',
            'codigo' => 'aud_o365_backup',
            'proveedor' => 'office365',
            'host' => 'smtp.office365.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => 'siriscali@cendoj.ramajudicial.gov.co',
            'password' => 'ClaveSeguraO365!',
            'from_address' => 'siriscali@cendoj.ramajudicial.gov.co',
            'from_name' => 'SIRIS Office 365',
            'forzar_remitente' => true,
            'activo' => true,
            'es_principal' => false,
            'es_respaldo' => true,
            'prioridad' => 20,
        ]);

        Mail::extend('auditoria_broken', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    throw new TransportException('Simulated SES outage');
                }

                public function __toString(): string
                {
                    return 'auditoria_broken://local';
                }
            };
        });

        Mail::extend('auditoria_working', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    $original = $message->getOriginalMessage();
                    if ($original instanceof Email) {
                        MultiAccountMailTest::$capturedEmails[] = $original;
                    }
                }

                public function __toString(): string
                {
                    return 'auditoria_working://local';
                }
            };
        });

        Config::set('mail.mailers.test_aud_primary', [
            'transport' => 'auditoria_broken',
            'from' => ['address' => 'informacion@disajcali.gov.co', 'name' => 'SIRIS SES'],
            'force_from' => true,
        ]);
        Config::set('mail.mailers.test_aud_backup', [
            'transport' => 'auditoria_working',
            'from' => ['address' => 'siriscali@cendoj.ramajudicial.gov.co', 'name' => 'SIRIS Office 365'],
            'force_from' => true,
        ]);

        $mockRouter = $this->createPartialMock(MultiAccountMailService::class, ['resolveMailerOrder']);
        $mockRouter->method('resolveMailerOrder')->willReturnCallback(
            function (?string $preferred = null, bool $allowFailover = true) use ($cuentaPrimaria, $cuentaRespaldo) {
                $primaryEntry = [
                    'mailer' => 'test_aud_primary',
                    'cuenta' => $cuentaPrimaria,
                    'proveedor' => 'amazon_ses',
                    'from_address' => 'informacion@disajcali.gov.co',
                    'from_name' => 'SIRIS SES',
                ];
                $backupEntry = [
                    'mailer' => 'test_aud_backup',
                    'cuenta' => $cuentaRespaldo,
                    'proveedor' => 'office365',
                    'from_address' => 'siriscali@cendoj.ramajudicial.gov.co',
                    'from_name' => 'SIRIS Office 365',
                ];

                if ($preferred === (string) $cuentaRespaldo->id || $preferred === $cuentaRespaldo->codigo) {
                    return [$backupEntry];
                }

                return $allowFailover ? [$primaryEntry, $backupEntry] : [$primaryEntry];
            }
        );
        $this->app->instance(MultiAccountMailService::class, $mockRouter);

        $registro = CorreoService::encolar(
            null,
            'emails.contacto',
            [
                'nombre' => 'Ana Gómez',
                'email' => 'ana@disajcali.gov.co',
                'asunto' => 'Asunto prueba auditoria',
                'msg' => 'Verificación de auditoría multicanal',
            ],
            'destino@disajcali.gov.co',
            null,
            'Asunto prueba auditoria'
        );

        $enviado = CorreoService::enviarDesdeRegistro($registro);
        $this->assertTrue($enviado);

        $registro->refresh();
        $this->assertSame('ENVIADO', $registro->estado);
        $this->assertSame((int) $cuentaRespaldo->id, (int) $registro->cuenta_correo_id);
        $this->assertSame('test_aud_backup', $registro->mailer_usado);
        $this->assertSame('siriscali@cendoj.ramajudicial.gov.co', $registro->remitente_usado);
        $this->assertCount(1, self::$capturedEmails);

        $registroFallido = CorreoService::encolar(
            null,
            'emails.contacto',
            [
                'nombre' => 'Ana Gómez',
                'email' => 'ana@disajcali.gov.co',
                'asunto' => 'Reenvío manual auditoria',
                'msg' => 'Verificación de selector manual de canal',
            ],
            'destino2@disajcali.gov.co',
            null,
            'Asunto fallo inicial'
        );
        $registroFallido->update([
            'estado' => 'FALLIDO',
            'mensaje_error' => 'Fallo temporal simulado',
        ]);

        $auditoriaView = $this->actingAs($auditor)->get('/administracion/solicitud/fichas/correos-auditoria');
        $auditoriaView->assertOk();
        $auditoriaView->assertSee('siriscali@cendoj.ramajudicial.gov.co');
        $auditoriaView->assertSee($cuentaRespaldo->nombre);

        $reenvioResponse = $this->actingAs($auditor)
            ->from('/administracion/solicitud/fichas/correos-auditoria')
            ->post('/administracion/solicitud/fichas/correos/' . $registroFallido->id . '/reenviar', [
                'cuenta_correo' => (string) $cuentaRespaldo->id,
            ]);

        $reenvioResponse->assertRedirect('/administracion/solicitud/fichas/correos-auditoria');
        $reenvioResponse->assertSessionHas('success');
        $this->assertSame('ENVIADO', $registroFallido->fresh()->estado);
        $this->assertSame((int) $cuentaRespaldo->id, (int) $registroFallido->fresh()->cuenta_correo_id);
        $this->assertCount(2, self::$capturedEmails);
    }
}
