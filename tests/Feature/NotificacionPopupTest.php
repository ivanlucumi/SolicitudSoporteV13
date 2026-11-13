<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Contador;
use App\Models\Especial;
use App\Models\NotificacionPopup;
use App\Models\Noticias;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NotificacionPopupTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // 1. Tabla users para autenticación
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('cedula')->nullable();
                $table->string('name')->default('Admin');
                $table->string('lastname')->nullable()->default('User');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('rol')->default('1');
                $table->string('tipo_rol')->nullable();
                $table->integer('cambiopassword')->default(1);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // 2. Tabla notificaciones_popup
        if (!Schema::hasTable('notificaciones_popup')) {
            Schema::create('notificaciones_popup', function (Blueprint $table) {
                $table->id();
                $table->string('titulo', 200);
                $table->text('contenido')->nullable();
                $table->string('imagen')->nullable();
                $table->string('documento')->nullable();
                $table->string('documento_nombre_original')->nullable();
                $table->string('url_enlace')->nullable();
                $table->string('url_texto_boton', 80)->default('Más Información');
                $table->boolean('activo')->default(true);
                $table->boolean('mostrar_una_vez')->default(true);
                $table->unsignedInteger('version_envio')->default(1);
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        // 3. Tablas requeridas por PrincipalController::index()
        if (!Schema::hasTable('contador_visitas')) {
            Schema::create('contador_visitas', function (Blueprint $table) {
                $table->id();
                $table->integer('visitas')->default(1);
                $table->date('fecha_visita')->nullable();
                $table->string('user_visita')->nullable();
                $table->string('ip_visita')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table) {
                $table->id();
                $table->string('bTitulo')->nullable();
                $table->string('bImagen')->nullable();
                $table->integer('bEstado')->default(1);
                $table->string('bCreador')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('noticias')) {
            Schema::create('noticias', function (Blueprint $table) {
                $table->id();
                $table->string('nTitulo')->nullable();
                $table->integer('nEstado')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('especial')) {
            Schema::create('especial', function (Blueprint $table) {
                $table->id();
                $table->string('eTitulo')->nullable();
                $table->integer('eEstado')->default(1);
                $table->timestamps();
            });
        }

        // Sembrar registro GLOBAL para contador si no existe
        if (!Contador::where('user_visita', 'GLOBAL')->exists()) {
            Contador::create([
                'user_visita'  => 'GLOBAL',
                'visitas'      => 10,
                'fecha_visita' => date('Y-m-d'),
            ]);
        }

        NotificacionPopup::limpiarCache();
    }

    protected function tearDown(): void
    {
        NotificacionPopup::limpiarCache();
        parent::tearDown();
    }

    /**
     * Crear usuario administrador para pruebas (rol = 1).
     */
    protected function crearAdmin(): User
    {
        return User::create([
            'name'           => 'Admin',
            'lastname'       => 'Principal',
            'email'          => 'admin_' . uniqid() . '@ramajudicial.gov.co',
            'password'       => bcrypt('Secret123!'),
            'rol'            => '1',
            'cambiopassword' => 1,
        ]);
    }

    /**
     * Crear usuario estándar sin permisos de administrador (rol = 3).
     */
    protected function crearUsuarioComun(): User
    {
        return User::create([
            'name'           => 'Funcionario',
            'lastname'       => 'Prueba',
            'email'          => 'user_' . uniqid() . '@ramajudicial.gov.co',
            'password'       => bcrypt('Secret123!'),
            'rol'            => '3',
            'cambiopassword' => 1,
        ]);
    }

    public function test_unauthenticated_user_cannot_access_popups_admin(): void
    {
        $response = $this->get(route('admin.popups.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_user_cannot_access_popups_admin(): void
    {
        $usuario = $this->crearUsuarioComun();

        $response = $this->actingAs($usuario)->get(route('admin.popups.index'));
        $response->assertStatus(302);
        $response->assertSessionHas('message-error', 'Sin privilegios para Ingresar');
    }

    public function test_admin_user_can_view_popups_index(): void
    {
        $admin = $this->crearAdmin();

        NotificacionPopup::create([
            'titulo'    => 'Aviso Prueba Index',
            'contenido' => 'Contenido de prueba',
            'activo'    => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.popups.index'));
        $response->assertStatus(200);
        $response->assertSee('Aviso Prueba Index');
        $response->assertSee('POP-UP ACTIVO ACTUALMENTE');
    }

    public function test_admin_can_create_popup_with_image_and_document(): void
    {
        $admin = $this->crearAdmin();

        $imagen = UploadedFile::fake()->image('comunicado.jpg', 600, 400);
        $documento = UploadedFile::fake()->create('resolucion_001.pdf', 500, 'application/pdf');

        $payload = [
            'titulo'           => 'Comunicado Oficial de Presidencia',
            'contenido'        => 'Se informa el cierre anticipado por mantenimiento.',
            'imagen'           => $imagen,
            'documento'        => $documento,
            'url_enlace'       => 'https://ramajudicial.gov.co/circular',
            'url_texto_boton'  => 'Ver Circular Completa',
            'activo'           => '1',
            'mostrar_una_vez'  => '1',
        ];

        $response = $this->actingAs($admin)->post(route('admin.popups.store'), $payload);

        $response->assertRedirect(route('admin.popups.index'));
        $response->assertSessionHas('message');

        $this->assertDatabaseHas('notificaciones_popup', [
            'titulo'                    => 'Comunicado Oficial de Presidencia',
            'url_enlace'                => 'https://ramajudicial.gov.co/circular',
            'url_texto_boton'           => 'Ver Circular Completa',
            'documento_nombre_original' => 'resolucion_001.pdf',
            'activo'                    => true,
            'mostrar_una_vez'           => true,
        ]);

        $popup = NotificacionPopup::where('titulo', 'Comunicado Oficial de Presidencia')->first();
        $this->assertNotNull($popup->imagen);
        $this->assertNotNull($popup->documento);

        // Limpieza de archivos temporales de prueba
        if (File::exists(public_path('uploads/popups/images/' . $popup->imagen))) {
            @File::delete(public_path('uploads/popups/images/' . $popup->imagen));
        }
        if (File::exists(public_path('uploads/popups/documents/' . $popup->documento))) {
            @File::delete(public_path('uploads/popups/documents/' . $popup->documento));
        }
    }

    public function test_creating_active_popup_deactivates_previous_active_ones(): void
    {
        $admin = $this->crearAdmin();

        $popup1 = NotificacionPopup::create([
            'titulo' => 'Primer Pop-up',
            'activo' => true,
        ]);

        $this->assertTrue($popup1->fresh()->activo);

        $payload = [
            'titulo'    => 'Segundo Pop-up',
            'contenido' => 'Este nuevo comunicado reemplaza al anterior',
            'activo'    => '1',
        ];

        $this->actingAs($admin)->post(route('admin.popups.store'), $payload);

        $this->assertFalse((bool)$popup1->fresh()->activo);
        $this->assertDatabaseHas('notificaciones_popup', [
            'titulo' => 'Segundo Pop-up',
            'activo' => true,
        ]);
    }

    public function test_admin_can_toggle_popup_active_status(): void
    {
        $admin = $this->crearAdmin();

        $popup = NotificacionPopup::create([
            'titulo' => 'Pop-up para toggle',
            'activo' => true,
        ]);

        // Desactivar
        $response = $this->actingAs($admin)->post(route('admin.popups.toggle', $popup->id));
        $this->assertFalse((bool)$popup->fresh()->activo);

        // Reactivar
        $response = $this->actingAs($admin)->post(route('admin.popups.toggle', $popup->id));
        $this->assertTrue((bool)$popup->fresh()->activo);
    }

    public function test_admin_can_update_popup(): void
    {
        $admin = $this->crearAdmin();

        $popup = NotificacionPopup::create([
            'titulo'    => 'Título Inicial',
            'contenido' => 'Texto Inicial',
            'activo'    => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.popups.update', $popup->id), [
            'titulo'          => 'Título Modificado Exitosamente',
            'contenido'       => 'Texto Actualizado',
            'url_enlace'      => 'https://google.com',
            'url_texto_boton' => 'Ir a Google',
            'activo'          => '1',
            'mostrar_una_vez' => '0',
        ]);

        $response->assertRedirect(route('admin.popups.index'));

        $this->assertDatabaseHas('notificaciones_popup', [
            'id'              => $popup->id,
            'titulo'          => 'Título Modificado Exitosamente',
            'contenido'       => 'Texto Actualizado',
            'url_texto_boton' => 'Ir a Google',
            'mostrar_una_vez' => false,
        ]);
    }

    public function test_admin_can_delete_popup_and_associated_files(): void
    {
        $admin = $this->crearAdmin();

        $dirImg = public_path('uploads/popups/images');
        if (!File::exists($dirImg)) {
            File::makeDirectory($dirImg, 0775, true);
        }
        $testImgName = 'test_delete_' . uniqid() . '.png';
        File::put($dirImg . '/' . $testImgName, 'dummy image content');

        $popup = NotificacionPopup::create([
            'titulo' => 'Pop-up para Eliminar',
            'imagen' => $testImgName,
            'activo' => false,
        ]);

        $this->assertFileExists($dirImg . '/' . $testImgName);

        $response = $this->actingAs($admin)->delete(route('admin.popups.destroy', $popup->id));
        $response->assertRedirect(route('admin.popups.index'));

        $this->assertDatabaseMissing('notificaciones_popup', [
            'id' => $popup->id,
        ]);

        $this->assertFileDoesNotExist($dirImg . '/' . $testImgName);
    }

    public function test_root_route_displays_active_popup_with_zero_lag_cache(): void
    {
        $popup = NotificacionPopup::create([
            'titulo'                    => 'MANTENIMIENTO PROGRAMADO RAÍZ',
            'contenido'                 => 'Detalle del mantenimiento del portal web.',
            'url_enlace'                => 'https://portal.ramajudicial.gov.co',
            'url_texto_boton'           => 'Conocer Más',
            'documento'                 => 'dummy.pdf',
            'documento_nombre_original' => 'Circular_2026.pdf',
            'activo'                    => true,
            'mostrar_una_vez'           => true,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        // Verificar que el modal global y sus contenidos estén en la respuesta HTML de la raíz
        $response->assertSee('modalNotificacionGlobal');
        $response->assertSee('data-backdrop="static"', false);
        $response->assertSee('data-keyboard="false"', false);
        $response->assertSee('Marcar como Visto y Cerrar');

        // Verificar que el pop-up quedó en caché
        $cached = Cache::get(NotificacionPopup::CACHE_KEY);
        $this->assertNotNull($cached);
        $this->assertEquals($popup->id, $cached->id);
    }

    public function test_admin_can_reenviar_popup_multiple_times(): void
    {
        $admin = $this->crearAdmin();

        $popup = NotificacionPopup::create([
            'titulo'        => 'Aviso Importante Reenviable',
            'version_envio' => 1,
            'activo'        => true,
        ]);

        $this->assertEquals(1, $popup->version_envio);

        // Reenviar primera vez
        $response = $this->actingAs($admin)->post(route('admin.popups.reenviar', $popup->id));
        $response->assertRedirect();
        $this->assertEquals(2, $popup->fresh()->version_envio);
        $this->assertTrue($popup->fresh()->activo);

        // Reenviar segunda vez
        $response2 = $this->actingAs($admin)->post(route('admin.popups.reenviar', $popup->id));
        $response2->assertRedirect();
        $this->assertEquals(3, $popup->fresh()->version_envio);
        $this->assertTrue($popup->fresh()->activo);
    }

    public function test_updating_popup_with_reenviar_increments_version(): void
    {
        $admin = $this->crearAdmin();

        $popup = NotificacionPopup::create([
            'titulo'        => 'Aviso Original',
            'version_envio' => 1,
            'activo'        => true,
        ]);

        $payload = [
            'titulo'            => 'Aviso Modificado con Reenvío',
            'reenviar_a_todos'  => '1',
            'activo'            => '1',
        ];

        $response = $this->actingAs($admin)->put(route('admin.popups.update', $popup->id), $payload);
        $response->assertRedirect(route('admin.popups.index'));

        $this->assertEquals(2, $popup->fresh()->version_envio);
        $this->assertEquals('Aviso Modificado con Reenvío', $popup->fresh()->titulo);
    }

    public function test_popup_activo_json_returns_active_data_in_real_time(): void
    {
        $popup = NotificacionPopup::create([
            'titulo'                    => 'Alerta en Vivo Sin Recargar',
            'contenido'                 => 'Instrucción directa para los usuarios.',
            'url_enlace'                => 'https://ejemplo.com',
            'url_texto_boton'           => 'Ver Alerta',
            'version_envio'             => 3,
            'activo'                    => true,
        ]);

        $response = $this->get(route('popup.activo.json'));
        $response->assertStatus(200);
        $response->assertJson([
            'activo' => true,
            'popup'  => [
                'id'              => $popup->id,
                'titulo'          => 'Alerta en Vivo Sin Recargar',
                'contenido'       => 'Instrucción directa para los usuarios.',
                'url_enlace'      => 'https://ejemplo.com',
                'url_texto_boton' => 'Ver Alerta',
                'version_envio'   => 3,
            ],
        ]);
    }

    public function test_popup_global_appears_across_multiple_routes(): void
    {
        $admin = $this->crearAdmin();

        // 1. En ruta raíz
        $resRaiz = $this->get('/');
        $resRaiz->assertStatus(200);
        $resRaiz->assertSee('modalNotificacionGlobal');

        // 2. En ruta de administración
        $resAdmin = $this->actingAs($admin)->get(route('admin.popups.index'));
        $resAdmin->assertStatus(200);
        $resAdmin->assertSee('modalNotificacionGlobal');
    }

    public function test_popup_activo_json_returns_false_when_no_active_popup(): void
    {
        NotificacionPopup::where('activo', true)->update(['activo' => false]);
        NotificacionPopup::limpiarCache();

        $response = $this->get(route('popup.activo.json'));
        $response->assertStatus(200);
        $response->assertJson([
            'activo' => false,
            'popup'  => null,
        ]);
    }
}
