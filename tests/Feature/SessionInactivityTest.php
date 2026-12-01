<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SessionInactivityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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
    }

    private function createAdmin(): User
    {
        $user = new User();
        $user->forceFill([
            'name' => 'Admin Inactividad',
            'lastname' => 'Seguridad',
            'email' => 'admin_inactivo_' . uniqid() . '@disajcali.gov.co',
            'password' => password_hash('PassSegura#2026', PASSWORD_BCRYPT, ['cost' => 12]),
            'rol' => '1',
            'cambiopassword' => 1,
        ]);
        $user->save();

        return $user;
    }

    public function test_inactivity_middleware_redirects_unauthenticated_user_with_warning(): void
    {
        $response = $this->get('/administrador/popups');

        $response->assertRedirect('/login');
        $response->assertSessionHas('warning');
    }

    public function test_inactivity_middleware_tracks_activity_and_allows_active_session(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/administrador/popups');

        $response->assertStatus(200);
        $this->assertNotNull(session('last_user_activity_time'));
        $this->assertLessThanOrEqual(time(), session('last_user_activity_time'));
    }

    public function test_inactivity_middleware_expires_session_after_60_minutes_of_inactivity_and_redirects_to_login(): void
    {
        $admin = $this->createAdmin();

        // Simular que la última actividad fue hace 61 minutos (3660 segundos)
        $hace61Minutos = time() - 3660;

        $response = $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $hace61Minutos])
            ->get('/administrador/popups');

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('60 minutos', (string) session('warning'));
    }

    public function test_inactivity_middleware_returns_json_401_for_ajax_request_when_inactive(): void
    {
        $admin = $this->createAdmin();
        $hace61Minutos = time() - 3660;

        $response = $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $hace61Minutos])
            ->getJson('/administrador/popups');

        $this->assertGuest();
        $response->assertStatus(401);
        $response->assertJson([
            'redirect' => '/login',
        ]);
    }

    public function test_logout_redirect_route_logs_out_and_redirects_to_login_with_warning(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/logout-redirect');

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHas('warning');
    }

    public function test_csrf_token_mismatch_419_on_protected_routes_redirects_to_login_with_warning(): void
    {
        $admin = $this->createAdmin();

        \Illuminate\Support\Facades\Route::post('/test-csrf-protected', function () {
            throw new \Illuminate\Session\TokenMismatchException('CSRF token mismatch');
        })->middleware(['web', 'auth', 'checarsesion']);

        $response = $this->actingAs($admin)->post('/test-csrf-protected');

        $response->assertRedirect('/login');
        $response->assertSessionHas('warning');
    }

    public function test_middleware_decision_allows_session_when_within_lifetime_and_terminates_when_exceeded(): void
    {
        $admin = $this->createAdmin();

        // 1. Actividad reciente (hace 10 minutos): Middleware permite la navegación normalmente
        $hace10Min = time() - 600;
        $responseActiva = $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $hace10Min])
            ->get('/administrador/popups');

        $responseActiva->assertOk();
        $this->assertAuthenticatedAs($admin);
        $this->assertGreaterThanOrEqual($hace10Min, session('last_user_activity_time'));

        // 2. Inactividad superior a 60 minutos (hace 61 minutos): Middleware toma la decisión de cerrar sesión
        $hace61Min = time() - 3660;
        $responseExpirada = $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $hace61Min])
            ->get('/administrador/popups');

        $this->assertGuest();
        $responseExpirada->assertRedirect('/login');
        $responseExpirada->assertSessionHas('warning');
        $this->assertStringContainsString('60 minutos', (string) session('warning'));
    }

    public function test_background_polling_popup_activo_does_not_update_activity_time(): void
    {
        $admin = $this->createAdmin();
        $initialActivity = time() - 1800; // 30 minutos atrás

        $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $initialActivity])
            ->getJson('/popup/activo');

        $this->assertSame($initialActivity, session('last_user_activity_time'));
    }

    public function test_inactivity_middleware_runs_globally_on_web_routes_and_logs_out_inactive_user(): void
    {
        $admin = $this->createAdmin();
        $hace65Minutos = time() - 3900; // 65 minutos atrás

        // Al acceder a cualquier ruta web autenticada tras 65 min de inactividad, ChecarSesion en web group lo expulsa
        $response = $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $hace65Minutos])
            ->get('/');

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('60 minutos', (string) session('warning'));
    }

    public function test_session_lifetime_env_configuration_is_strictly_enforced_by_middleware(): void
    {
        $admin = $this->createAdmin();

        // Probar que si en .env / config el lifetime es 45 minutos, se aplica estrictamente
        \Illuminate\Support\Facades\Config::set('session.lifetime', 45);

        // Hace 40 minutos (aún dentro de los 45 min): permitido
        $hace40Min = time() - (40 * 60);
        $activa45 = $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $hace40Min])
            ->get('/administrador/popups');
        $activa45->assertOk();
        $this->assertAuthenticated();

        // Hace 46 minutos (excede los 45 min): expulsado con mensaje de 45 minutos
        $hace46Min = time() - (46 * 60);
        $expirada45 = $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $hace46Min])
            ->get('/administrador/popups');
        $this->assertGuest();
        $expirada45->assertRedirect('/login');
        $this->assertStringContainsString('45 minutos', (string) session('warning'));

        // Probar que cuando es 60 minutos (valor oficial de .env), se aplica estrictamente
        \Illuminate\Support\Facades\Config::set('session.lifetime', 60);

        // Hace 55 minutos (dentro de los 60 min): permitido
        $hace55Min = time() - (55 * 60);
        $activa60 = $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $hace55Min])
            ->get('/administrador/popups');
        $activa60->assertOk();
        $this->assertAuthenticated();

        // Hace 61 minutos (excede los 60 min): expulsado con mensaje de 60 minutos
        $hace61Min = time() - (61 * 60);
        $expirada60 = $this->actingAs($admin)
            ->withSession(['last_user_activity_time' => $hace61Min])
            ->get('/administrador/popups');
        $this->assertGuest();
        $expirada60->assertRedirect('/login');
        $this->assertStringContainsString('60 minutos', (string) session('warning'));
    }
}

