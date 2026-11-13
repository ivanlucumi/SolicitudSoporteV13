<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Support\SesSmtpCredentialsResolver;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Tests\TestCase;

class PasswordResetEncodingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('cedula')->nullable();
                $table->string('name')->default('Test');
                $table->string('lastname')->nullable()->default('User');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('rol')->default('3');
                $table->string('tipo_rol')->nullable();
                $table->integer('cambiopassword')->default(1);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        $resetTable = config('auth.passwords.users.table', 'password_reset_tokens');
        if (!Schema::hasTable($resetTable)) {
            Schema::create($resetTable, function (Blueprint $table) {
                $table->string('email')->index();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    /**
     * Verifica que la notificación de reseteo de contraseña renderice el correo HTML y texto
     * (incluyendo el componente subcopy) sin fallar por encoding UTF-8 / ASCII, incluso
     * con nombres con caracteres especiales o codificación mixta.
     */
    public function test_reset_password_mail_renders_without_encoding_exception(): void
    {
        // Simular nombre con tildes / caracteres especiales
        $user = new User([
            'email' => 'jose.perez@cendoj.ramajudicial.gov.co',
            'name'  => 'José Pérez Ñáñez'
        ]);

        $notification = new ResetPasswordNotification('sample-token-abc-123');
        $mail = $notification->toMail($user);

        $html = (string) $mail->render();

        $this->assertNotEmpty($html);
        $this->assertStringContainsString('restablecimiento de contraseña', $html);
        // Debe contener el subcopy en español o enlace
        $this->assertTrue(
            str_contains($html, 'Si tiene problemas al hacer clic') ||
            str_contains($html, 'trouble') ||
            str_contains($html, 'password/reset')
        );
    }

    /**
     * Verifica que incluso si los datos del usuario vienen con bytes ISO-8859-1 (Latin-1),
     * la notificación y subcopy sanitizan la entrada y CommonMark no arroja excepción de encoding.
     */
    public function test_reset_password_mail_handles_non_utf8_bytes_gracefully(): void
    {
        // 0xF1 es 'ñ' y 0xE9 es 'é' en ISO-8859-1, bytes inválidos en UTF-8 puro
        $latin1Name = "Jos" . chr(0xE9) . " P" . chr(0xE9) . "rez";

        $user = new User([
            'email' => 'test.latin1@cendoj.ramajudicial.gov.co',
            'name'  => $latin1Name
        ]);

        $notification = new ResetPasswordNotification('test-token-777');
        $mail = $notification->toMail($user);

        $html = (string) $mail->render();

        $this->assertNotEmpty($html);
    }

    /**
     * Verifica la derivación y resolución automática de credenciales SMTP para AWS SES SigV4
     * sin afectar hosts SMTP estándar ni credenciales IAM SMTP dedicadas ya válidas.
     */
    public function test_ses_smtp_credentials_resolver_normalizes_misconfigured_credentials(): void
    {
        $awsKey = 'AKIAEXAMPLEKEY123456';
        $awsSecret = 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY';
        $expectedDerived = SesSmtpCredentialsResolver::deriveSmtpPassword($awsSecret, 'us-east-2');

        // Caso 1: Correo institucional puesto como MAIL_USERNAME frente a AWS SES -> resuelve a IAM + SigV4 SMTP
        $resolvedFromEmail = SesSmtpCredentialsResolver::resolve(
            'email-smtp.us-east-2.amazonaws.com',
            'siriscali@disajcali.gov.co',
            'legacy-mailbox-pass',
            $awsKey,
            $awsSecret,
            'us-east-2'
        );
        $this->assertSame($awsKey, $resolvedFromEmail['username']);
        $this->assertSame($expectedDerived, $resolvedFromEmail['password']);

        // Caso 2: AWS_ACCESS_KEY_ID + AWS_SECRET_ACCESS_KEY cruda -> deriva automáticamente
        $resolvedFromRawSecret = SesSmtpCredentialsResolver::resolve(
            'email-smtp.us-east-2.amazonaws.com',
            $awsKey,
            $awsSecret,
            $awsKey,
            $awsSecret,
            'us-east-2'
        );
        $this->assertSame($awsKey, $resolvedFromRawSecret['username']);
        $this->assertSame($expectedDerived, $resolvedFromRawSecret['password']);

        // Caso 3: Contraseña ya derivada o usuario SMTP dedicado distinto -> se conserva intacto
        $preservedDedicated = SesSmtpCredentialsResolver::resolve(
            'email-smtp.us-east-2.amazonaws.com',
            'AKIADEDICATEDSMTPUSER',
            'dedicated-smtp-password',
            $awsKey,
            $awsSecret,
            'us-east-2'
        );
        $this->assertSame('AKIADEDICATEDSMTPUSER', $preservedDedicated['username']);
        $this->assertSame('dedicated-smtp-password', $preservedDedicated['password']);

        // Caso 4: Servidor SMTP tradicional -> nunca se altera
        $preservedClassic = SesSmtpCredentialsResolver::resolve(
            'mail.disajcali.gov.co',
            'siriscali@disajcali.gov.co',
            'mailbox-pass',
            $awsKey,
            $awsSecret,
            'us-east-2'
        );
        $this->assertSame('siriscali@disajcali.gov.co', $preservedClassic['username']);
        $this->assertSame('mailbox-pass', $preservedClassic['password']);
    }

    /**
     * Verifica que una falla SMTP/TransportException en recuperación de contraseña
     * se registre de forma segura y devuelva un error legible al usuario en lugar de un 500.
     */
    public function test_forgot_password_handles_mail_transport_failure_gracefully(): void
    {
        Config::set('captcha.disable', true);
        RateLimiter::clear('password-reset-127.0.0.1');

        $user = User::create([
            'cedula' => '99887766',
            'name' => 'Usuario',
            'lastname' => 'Pruebas',
            'email' => 'soporte.fail@cendoj.ramajudicial.gov.co',
            'password' => Hash::make('Secret123!'),
            'rol' => '3',
            'cambiopassword' => 1,
        ]);

        Mail::extend('failing_smtp', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    throw new TransportException('535 Authentication Credentials Invalid');
                }

                public function __toString(): string
                {
                    return 'failing_smtp://local';
                }
            };
        });

        Config::set('mail.mailers.failing_smtp', ['transport' => 'failing_smtp']);
        Config::set('mail.default', 'failing_smtp');

        $response = $this->from('/login')->post('/password/email', [
            'email' => $user->email,
            'captcha' => 'bypass',
            '_source' => 'reset',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertSame('reset', session()->getOldInput('_source'));
    }

    /**
     * Verifica que el flujo completo de recuperación envíe correctamente la notificación
     * cuando el transporte de correo opera normalmente.
     */
    public function test_forgot_password_sends_reset_notification_when_mail_works(): void
    {
        Config::set('captcha.disable', true);
        RateLimiter::clear('password-reset-127.0.0.1');
        Notification::fake();

        $user = User::create([
            'cedula' => '55443322',
            'name' => 'Ana',
            'lastname' => 'Gómez',
            'email' => 'ana.gomez@cendoj.ramajudicial.gov.co',
            'password' => Hash::make('Secret123!'),
            'rol' => '3',
            'cambiopassword' => 1,
        ]);

        $response = $this->from('/login')->post('/password/email', [
            'email' => $user->email,
            'captcha' => 'bypass',
            '_source' => 'reset',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('status');
        $response->assertSessionHas('success_swal');
        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }
}
