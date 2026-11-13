<?php

namespace Tests\Feature;

use App\Models\ContrasenaDispositivo;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContrasenasDispositivosTest extends TestCase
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

        if (! Schema::hasTable('contrasenas_dispositivos')) {
            Schema::create('contrasenas_dispositivos', function (Blueprint $table) {
                $table->id();
                $table->string('ciudad', 150)->index();
                $table->string('edificio', 150)->index();
                $table->string('piso', 100);
                $table->string('tipo_dispositivo', 100)->nullable();
                $table->string('dispositivo', 150)->index();
                $table->string('ip', 50)->nullable();
                $table->text('password');
                $table->string('foto', 255)->nullable();
                $table->text('observaciones')->nullable();
                $table->unsignedInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ciudades')) {
            Schema::create('ciudades', function (Blueprint $table) {
                $table->string('codigoCiudad')->primary();
                $table->string('nombreCiudad');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('edificios')) {
            Schema::create('edificios', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('ciudad_id')->nullable();
                $table->string('nombre_edificio');
                $table->string('estado')->nullable();
                $table->unsignedInteger('user_id')->nullable();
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

    private function createAdmin(string $plainPassword, int $bcryptCost = 12): User
    {
        $user = new User();
        $user->forceFill([
            'name' => 'Admin',
            'lastname' => 'Pruebas',
            'email' => 'admin_disp_' . uniqid() . '@disajcali.gov.co',
            'password' => password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => $bcryptCost]),
            'rol' => '1',
            'cambiopassword' => 1,
        ])->save();

        return $user;
    }

    private function createDevice(User $owner, string $secret = 'ClaveSwitch#2026'): ContrasenaDispositivo
    {
        return ContrasenaDispositivo::create([
            'ciudad' => 'CALI',
            'edificio' => 'PALACIO DE JUSTICIA',
            'piso' => 'PISO 2',
            'tipo_dispositivo' => 'SWICHE',
            'dispositivo' => 'SWITCH CORE PISO 2',
            'ip' => '10.20.30.40',
            'password' => $secret,
            'user_id' => $owner->id,
        ]);
    }

    public function test_get_directo_en_revelar_no_arroja_405_y_redirige_sin_exponer_clave(): void
    {
        $admin = $this->createAdmin('AdminSecret#2026');
        $device = $this->createDevice($admin, 'UltraSecretaSwitch#99');

        $response = $this->actingAs($admin)
            ->get("https://spa.disajcali.gov.co/administrador/contrasenas-dispositivos/{$device->id}/revelar");

        $response->assertRedirect('/administrador/contrasenas-dispositivos');
        $response->assertSessionHas('warning');
        $this->assertStringNotContainsString('UltraSecretaSwitch#99', (string) $response->getContent());
    }

    public function test_get_directo_en_revelar_desde_edicion_regresa_a_edit_sin_405(): void
    {
        $admin = $this->createAdmin('AdminSecret#2026');
        $device = $this->createDevice($admin, 'SecretaEdicion#88');

        $response = $this->actingAs($admin)
            ->withHeader('Referer', "https://spa.disajcali.gov.co/administrador/contrasenas-dispositivos/{$device->id}/edit")
            ->get("https://spa.disajcali.gov.co/administrador/contrasenas-dispositivos/{$device->id}/revelar");

        $response->assertRedirect("/administrador/contrasenas-dispositivos/{$device->id}/edit");
        $response->assertSessionHas('warning');
    }

    public function test_get_json_en_revelar_devuelve_405_controlado_sin_exponer_clave(): void
    {
        $admin = $this->createAdmin('AdminSecret#2026');
        $device = $this->createDevice($admin, 'NoExponerJson#77');

        $response = $this->actingAs($admin)
            ->getJson("/administrador/contrasenas-dispositivos/{$device->id}/revelar");

        $response->assertStatus(405)
            ->assertJson([
                'success' => false,
            ]);
        $this->assertStringNotContainsString('NoExponerJson#77', (string) $response->getContent());
    }

    public function test_post_revelar_autentica_administrador_l85_y_l13_y_rechaza_clave_incorrecta(): void
    {
        $adminL85 = $this->createAdmin('ClaveAdminL85!', 10);
        $device = $this->createDevice($adminL85, 'CiscoRouter#5544');

        // Rechaza clave errónea con 422 sin filtrar la contraseña
        $bad = $this->actingAs($adminL85)
            ->postJson("/administrador/contrasenas-dispositivos/{$device->id}/revelar", [
                'login_password' => 'ClaveEquivocada',
            ]);

        $bad->assertStatus(422)
            ->assertJson(['success' => false]);
        $this->assertStringNotContainsString('CiscoRouter#5544', (string) $bad->getContent());

        // Acepta clave correcta (hash bcrypt $2y$10$ heredado de L8.5)
        $ok = $this->actingAs($adminL85)
            ->postJson("/administrador/contrasenas-dispositivos/{$device->id}/revelar", [
                'login_password' => 'ClaveAdminL85!',
            ]);

        $ok->assertStatus(200)
            ->assertJson([
                'success' => true,
                'password' => 'CiscoRouter#5544',
                'dispositivo' => 'SWITCH CORE PISO 2',
            ]);
    }

    public function test_no_administrador_e_invitado_no_pueden_acceder_ni_por_get_ni_por_post(): void
    {
        $admin = $this->createAdmin('AdminSecret#2026');
        $device = $this->createDevice($admin, 'Privada#2026');

        $usuarioNormal = new User();
        $usuarioNormal->forceFill([
            'name' => 'Usuario',
            'lastname' => 'Normal',
            'email' => 'usuario_' . uniqid() . '@disajcali.gov.co',
            'password' => password_hash('UserPass#2026', PASSWORD_BCRYPT, ['cost' => 12]),
            'rol' => '3',
            'cambiopassword' => 1,
        ])->save();

        // Invitado
        $this->get("/administrador/contrasenas-dispositivos/{$device->id}/revelar")
            ->assertRedirect('/login');

        // Rol no administrador
        $this->actingAs($usuarioNormal)
            ->get("/administrador/contrasenas-dispositivos/{$device->id}/revelar")
            ->assertStatus(302);
        $this->actingAs($usuarioNormal)
            ->postJson("/administrador/contrasenas-dispositivos/{$device->id}/revelar", [
                'login_password' => 'UserPass#2026',
            ])
            ->assertStatus(302);
    }

    public function test_vistas_contrasenas_dispositivos_usan_rutas_relativas_y_method_post(): void
    {
        Config::set('app.url', 'http://otro-dominio.ejemplo');

        $admin = $this->createAdmin('AdminSecret#2026');
        $device = $this->createDevice($admin, 'ClaveVista#2026');

        $index = $this->actingAs($admin)->get('https://spa.disajcali.gov.co/administrador/contrasenas-dispositivos');
        $index->assertStatus(200);
        $indexHtml = (string) $index->getContent();
        $this->assertStringContainsString('<form id="formConfirmarLogin" method="POST" action=""', $indexHtml);
        $this->assertStringContainsString('"/administrador/contrasenas-dispositivos/" + activeTargetId + "/revelar"', $indexHtml);
        $this->assertStringNotContainsString('http://otro-dominio.ejemplo/administrador/contrasenas-dispositivos', $indexHtml);

        $edit = $this->actingAs($admin)->get("https://spa.disajcali.gov.co/administrador/contrasenas-dispositivos/{$device->id}/edit");
        $edit->assertStatus(200);
        $editHtml = (string) $edit->getContent();
        $this->assertStringContainsString("fetch(\"/administrador/contrasenas-dispositivos/{$device->id}/revelar\"", $editHtml);
        $this->assertStringNotContainsString('http://otro-dominio.ejemplo/administrador/contrasenas-dispositivos', $editHtml);
    }
}

