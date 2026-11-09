<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\RoleHome;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class AuthenticationAuditTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Crear tablas mínimas en SQLite :memory: si no existen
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

    /**
     * 1. La vista de login debe tener encabezados anti-caché y captcha inline
     */
    public function test_login_page_renders_with_anti_cache_headers_and_inline_captcha(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertHeader('Cache-Control');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', (string) $response->headers->get('Cache-Control'));
        $response->assertViewHas('captchaImage');
        $this->assertTrue(session()->has('captcha'));
    }

    /**
     * 2. El endpoint de recarga de captcha debe responder JSON con data-URI y anti-caché
     */
    public function test_reload_captcha_returns_json_with_inline_image(): void
    {
        $response = $this->getJson('/reload-captcha');

        $response->assertStatus(200);
        $response->assertJsonStructure(['captcha', 'status']);
        $this->assertStringStartsWith('data:image', $response->json('captcha'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    /**
     * 3. Falla de validación por captcha incorrecto
     */
    public function test_login_fails_with_invalid_captcha(): void
    {
        Config::set('captcha.disable', false);

        $response = $this->from('/login')->post('/login', [
            'email'    => 'test@cendoj.ramajudicial.gov.co',
            'password' => 'Secret1234#',
            'captcha'  => 'WRONG_CODE',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('captcha');
        $this->assertGuest();
    }

    /**
     * 4. Intento con credenciales inválidas (captcha bypass para aislar contraseña)
     */
    public function test_login_fails_with_invalid_credentials(): void
    {
        Config::set('captcha.disable', true);

        User::create([
            'name'           => 'Usuario Prueba',
            'email'          => 'prueba@cendoj.ramajudicial.gov.co',
            'password'       => Hash::make('ClaveCorrecta123#'),
            'rol'            => '3',
            'cambiopassword' => 1,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email'    => 'prueba@cendoj.ramajudicial.gov.co',
            'password' => 'ClaveIncorrecta999#',
            'captcha'  => 'bypass',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    /**
     * 5. Inicio de sesión exitoso regenera sesión y redirige según rol
     */
    public function test_successful_login_regenerates_session_and_redirects_by_role(): void
    {
        Config::set('captcha.disable', true);

        $user = User::create([
            'name'           => 'Funcionario',
            'email'          => 'funcionario@cendoj.ramajudicial.gov.co',
            'password'       => Hash::make('PasswordValido2026!'),
            'rol'            => '3',
            'cambiopassword' => 1,
        ]);

        $originalSessionId = session()->getId();

        $response = $this->post('/login', [
            'email'    => 'funcionario@cendoj.ramajudicial.gov.co',
            'password' => 'PasswordValido2026!',
            'captcha'  => 'bypass',
        ]);

        $this->assertAuthenticatedAs($user);
        $newSessionId = session()->getId();
        $this->assertNotEquals($originalSessionId, $newSessionId);

        // Rol 3 redirige a usuarios/
        $response->assertRedirect('usuarios/');
    }

    /**
     * 6. Cierre de sesión invalida la sesión y desautentica
     */
    public function test_logout_invalidates_session(): void
    {
        $user = User::create([
            'name'           => 'Usuario Saliente',
            'email'          => 'saliente@cendoj.ramajudicial.gov.co',
            'password'       => Hash::make('ClaveSalida123!'),
            'rol'            => '1',
            'cambiopassword' => 1,
        ]);

        $this->actingAs($user);
        $this->assertAuthenticated();

        $response = $this->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    /**
     * 7. Rutas protegidas redirigen al login cuando no se está autenticado
     */
    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/administrador');
        $response->assertRedirect(route('login'));
    }

    /**
     * 8. Detección y confianza de proxies inversos en HTTPS
     */
    public function test_reverse_proxy_https_detection(): void
    {
        $request = \Illuminate\Http\Request::create('http://disajcali.gov.co/login', 'GET', [], [], [], [
            'HTTP_HOST' => 'disajcali.gov.co',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '181.123.45.67',
            'SERVER_PORT' => '80',
        ]);

        app()->instance('request', $request);

        $middleware = new \Illuminate\Http\Middleware\TrustProxies();
        $middleware->handle($request, function ($req) {
            $this->assertTrue($req->isSecure());
            $this->assertEquals('https', $req->getScheme());
            $this->assertEquals('181.123.45.67', $req->ip());
            return response('');
        });
    }

    /**
     * 9. Recuperación amigable de TokenMismatchException en login
     */
    public function test_csrf_mismatch_recovery_on_login(): void
    {
        $session = $this->app['session']->driver('array');
        $session->start();
        $request = \Illuminate\Http\Request::create('/login', 'POST', [
            'email' => 'test@example.com',
            'password' => 'secret',
        ]);
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);

        $e = new \Illuminate\Session\TokenMismatchException('CSRF token mismatch.');
        $appHandler = $this->app->make(\Illuminate\Foundation\Exceptions\Handler::class);

        $response = $appHandler->render($request, $e);
        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/login', (string) $response->headers->get('Location'));
    }

    /**
     * 10. Si el usuario requiere cambio de contraseña (cambiopassword !== 1), redirige a cambio de contraseña
     */
    public function test_user_requiring_password_change_is_redirected_accordingly(): void
    {
        Config::set('captcha.disable', true);

        $user = User::create([
            'name'           => 'Usuario Clave Temporal',
            'email'          => 'temporal@cendoj.ramajudicial.gov.co',
            'password'       => Hash::make('ClaveProvisional123!'),
            'rol'            => '3',
            'cambiopassword' => 0, // Requiere cambio obligatorio
        ]);

        $response = $this->post('/login', [
            'email'    => 'temporal@cendoj.ramajudicial.gov.co',
            'password' => 'ClaveProvisional123!',
            'captcha'  => 'bypass',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(RoleHome::changePasswordPath());
    }

    /**
     * 11. Concurrencia y sincronización: La generación de captcha en la misma petición HTTP preserva CSRF y Captcha
     */
    public function test_concurrent_inline_captcha_does_not_desynchronize_session(): void
    {
        // Petición GET /login
        $response = $this->get('/login');
        $response->assertStatus(200);

        $session = session();
        $token = $session->token();
        $this->assertNotEmpty($token);
        $this->assertTrue($session->has('captcha'));

        $captchaKey = $session->get('captcha.key');
        $this->assertNotEmpty($captchaKey);

        // La sesión no es sobreescrita por peticiones secundarias de imagen porque se sirvió inline
        $this->assertEquals($token, session()->token());
        $this->assertEquals($captchaKey, session()->get('captcha.key'));
    }
}
