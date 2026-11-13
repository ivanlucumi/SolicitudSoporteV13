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

    public function test_protected_views_include_client_side_inactivity_timer(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/administrador/popups');

        $response->assertStatus(200);
        $html = (string) $response->getContent();

        $this->assertStringContainsString('siris_last_user_activity', $html);
        $this->assertStringContainsString('maxIdleMinutes = 60', $html);
        $this->assertStringContainsString('/logout-redirect', $html);
    }
}

