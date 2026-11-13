<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class CrossVersionAuthCompatibilityTest extends TestCase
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
                $table->string('email');
                $table->string('password');
                $table->string('rol')->default('3');
                $table->string('tipo_rol')->nullable();
                $table->integer('cambiopassword')->default(1);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }
    }

    public function test_laravel_85_bcrypt_cost_10_login_preserves_hash_and_authenticates(): void
    {
        Config::set('captcha.disable', true);

        $l85Hash = password_hash('ClaveLegacyL85!', PASSWORD_BCRYPT, ['cost' => 10]);

        $user = User::create([
            'name' => 'Usuario L85',
            'email' => 'legacy85@cendoj.ramajudicial.gov.co',
            'password' => $l85Hash,
            'rol' => '3',
            'cambiopassword' => 1,
        ]);

        $response = $this->post('/login', [
            'email' => '  LEGACY85@cendoj.ramajudicial.gov.co  ',
            'password' => 'ClaveLegacyL85!',
            'captcha' => 'bypass',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('usuarios/');

        $user->refresh();
        $this->assertFalse(config('hashing.rehash_on_login'));
        $this->assertSame($l85Hash, $user->password);
    }

    public function test_laravel_13_bcrypt_cost_12_login_also_authenticates(): void
    {
        Config::set('captcha.disable', true);

        $l13Hash = password_hash('ClaveNuevaL13#2026', PASSWORD_BCRYPT, ['cost' => 12]);

        $user = User::create([
            'name' => 'Usuario L13',
            'email' => 'nuevo13@cendoj.ramajudicial.gov.co',
            'password' => $l13Hash,
            'rol' => '1',
            'cambiopassword' => 1,
        ]);

        $response = $this->post('/login', [
            'email' => 'nuevo13@cendoj.ramajudicial.gov.co',
            'password' => 'ClaveNuevaL13#2026',
            'captcha' => 'bypass',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('administrador/');
    }

    public function test_remember_token_from_laravel_85_is_preserved_across_l13_login_and_logout(): void
    {
        Config::set('captcha.disable', true);

        $l85RememberToken = Str::random(60);

        $user = User::create([
            'name' => 'Usuario Dual',
            'email' => 'dual@cendoj.ramajudicial.gov.co',
            'password' => password_hash('DualPass2026!', PASSWORD_BCRYPT, ['cost' => 10]),
            'rol' => '3',
            'cambiopassword' => 1,
        ]);
        $user->setRememberToken($l85RememberToken);
        $user->save();

        // Login con Recordar sesion en Laravel 13
        $this->post('/login', [
            'email' => 'dual@cendoj.ramajudicial.gov.co',
            'password' => 'DualPass2026!',
            'captcha' => 'bypass',
            'remember' => 'on',
        ])->assertRedirect('usuarios/');

        $user->refresh();
        $this->assertSame($l85RememberToken, $user->remember_token);

        // Logout en Laravel 13 no debe invalidar el remember_token compartido con Laravel 8.5
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $user->refresh();
        $this->assertSame($l85RememberToken, $user->remember_token);
    }

    public function test_duplicate_email_rows_authenticate_against_matching_password_account(): void
    {
        Config::set('captcha.disable', true);

        $first = new User();
        $first->forceFill([
            'name' => 'Cuenta Vieja',
            'email' => 'duplicado@cendoj.ramajudicial.gov.co',
            'password' => password_hash('ClaveVieja111!', PASSWORD_BCRYPT, ['cost' => 10]),
            'rol' => '3',
            'cambiopassword' => 1,
        ])->save();

        $second = new User();
        $second->forceFill([
            'name' => 'Cuenta Activa',
            'email' => 'duplicado@cendoj.ramajudicial.gov.co',
            'password' => password_hash('ClaveActiva222!', PASSWORD_BCRYPT, ['cost' => 10]),
            'rol' => '1',
            'cambiopassword' => 1,
        ])->save();

        $response = $this->post('/login', [
            'email' => 'duplicado@cendoj.ramajudicial.gov.co',
            'password' => 'ClaveActiva222!',
            'captcha' => 'bypass',
        ]);

        $this->assertAuthenticatedAs($second);
        $response->assertRedirect('administrador/');
    }

    public function test_session_cookie_is_isolated_from_laravel_85_and_siris_connection_resolves_when_dual_db(): void
    {
        $cookieName = config('session.cookie');
        $this->assertNotEquals('siriscali_session', $cookieName);
        $this->assertNotEquals('laravel_session', $cookieName);
        $this->assertNotEquals('laravel-session', $cookieName);
        $this->assertNotNull(config('database.connections.siris'));

        $origDefault = config('database.default');
        $origMysqlDb = config('database.connections.mysql.database');
        $origSirisDb = config('database.connections.siris.database');
        $origExplicit = config('auth.providers.users.auth_connection');

        try {
            // En configuración base de pruebas usa la conexión por defecto
            $this->assertNull((new User())->getConnectionName());

            // Caso 1 (configuración .env compartida): mysql = disajcal_solicitud_soporte y siris = disajcal_sirisver13
            // No debe enrutar User hacia disajcal_sirisver13; debe mantener mysql (null -> default).
            Config::set('database.default', 'mysql');
            Config::set('auth.providers.users.auth_connection', null);
            Config::set('database.connections.mysql.database', 'disajcal_solicitud_soporte');
            Config::set('database.connections.siris.database', 'disajcal_sirisver13');
            $this->assertNull((new User())->getConnectionName());

            // Caso 2 (configuración .env invertida): mysql = disajcal_sirisver13 y siris = disajcal_solicitud_soporte
            // Debe enrutar User automáticamente hacia `siris` (disajcal_solicitud_soporte).
            Config::set('database.connections.mysql.database', 'disajcal_sirisver13');
            Config::set('database.connections.siris.database', 'disajcal_solicitud_soporte');
            $this->assertSame('siris', (new User())->getConnectionName());

            // Caso 3: si ambas apuntan a disajcal_solicitud_soporte, conserva la conexión por defecto.
            Config::set('database.connections.mysql.database', 'disajcal_solicitud_soporte');
            $this->assertNull((new User())->getConnectionName());

            // Caso 4: override explícito por AUTH_DB_CONNECTION
            Config::set('auth.providers.users.auth_connection', 'siris');
            $this->assertSame('siris', (new User())->getConnectionName());
        } finally {
            Config::set('database.default', $origDefault);
            Config::set('database.connections.mysql.database', $origMysqlDb);
            Config::set('database.connections.siris.database', $origSirisDb);
            Config::set('auth.providers.users.auth_connection', $origExplicit);
        }
    }

    public function test_login_form_uses_relative_actions_and_works_under_custom_production_host(): void
    {
        $response = $this->get('https://spa.disajcali.gov.co/login');

        $response->assertStatus(200);
        $content = $response->getContent();
        $this->assertStringContainsString('action="/login"', $content);
        $this->assertStringContainsString('action="/password/email"', $content);
        $this->assertStringContainsString("fetch('/reload-captcha'", $content);
    }

    public function test_login_with_non_bcrypt_md5_password_authenticates_and_upgrades_to_bcrypt(): void
    {
        Config::set('captcha.disable', true);

        $plain = 'ClaveMd5_Prueba2026!';
        $md5Hash = md5($plain);

        $user = new User();
        $user->setRawAttributes([
            'name' => 'Usuario MD5',
            'email' => 'Lpalacioa_md5@cendoj.ramajudicial.gov.co',
            'password' => $md5Hash,
            'rol' => '3',
            'cambiopassword' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $user->save();

        $response = $this->post('/login', [
            'email' => '  Lpalacioa_md5@cendoj.ramajudicial.gov.co  ',
            'password' => $plain,
            'captcha' => 'bypass',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('usuarios/');

        $user->refresh();
        $this->assertTrue(User::isAlreadyHashed($user->password));
        $this->assertNotSame($md5Hash, $user->password);
        $this->assertTrue(Hash::check($plain, $user->password));
    }

    public function test_login_with_non_bcrypt_sha1_password_authenticates_and_upgrades_to_bcrypt(): void
    {
        Config::set('captcha.disable', true);

        $plain = 'ClaveSha1_Prueba2026!';
        $sha1Hash = sha1($plain);

        $user = new User();
        $user->setRawAttributes([
            'name' => 'Usuario SHA1',
            'email' => 'Lpalacioa_sha1@cendoj.ramajudicial.gov.co',
            'password' => $sha1Hash,
            'rol' => '3',
            'cambiopassword' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $user->save();

        $response = $this->post('/login', [
            'email' => 'Lpalacioa_sha1@cendoj.ramajudicial.gov.co',
            'password' => $plain,
            'captcha' => 'bypass',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('usuarios/');

        $user->refresh();
        $this->assertTrue(User::isAlreadyHashed($user->password));
        $this->assertNotSame($sha1Hash, $user->password);
    }

    public function test_login_with_non_bcrypt_plaintext_password_authenticates_and_upgrades_to_bcrypt(): void
    {
        Config::set('captcha.disable', true);

        $plain = 'TextoPlano12345';

        $user = new User();
        $user->forceFill([
            'name' => 'Usuario Plano',
            'email' => 'Lpalacioa_plano@cendoj.ramajudicial.gov.co',
            'password' => $plain,
            'rol' => '3',
            'cambiopassword' => 1,
        ]);
        $user->save();

        $response = $this->post('/login', [
            'email' => 'Lpalacioa_plano@cendoj.ramajudicial.gov.co',
            'password' => $plain,
            'captcha' => 'bypass',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('usuarios/');

        $user->refresh();
        $this->assertTrue(User::isAlreadyHashed($user->password));
        $this->assertNotSame($plain, $user->password);
    }

    public function test_login_with_non_bcrypt_password_and_wrong_credentials_does_not_throw_500_runtime_exception(): void
    {
        Config::set('captcha.disable', true);
        Config::set('hashing.bcrypt.verify', true); // Simula el entorno estricto que causaba el 500

        $user = new User();
        $user->forceFill([
            'name' => 'Usuario Fallido',
            'email' => 'Lpalacioa@cendoj.ramajudicial.gov.co',
            'password' => md5('ClaveCorrectaOriginal'),
            'rol' => '3',
            'cambiopassword' => 1,
        ]);
        $user->save();

        $response = $this->post('/login', [
            'email' => 'Lpalacioa@cendoj.ramajudicial.gov.co',
            'password' => 'ClaveIncorrecta',
            'captcha' => 'bypass',
        ]);

        // No debe arrojar error 500 (RuntimeException), sino redirección con errores de validación
        $this->assertGuest();
        $response->assertStatus(302);
        $response->assertSessionHasErrors('email');
    }
}

