<?php

namespace Tests\Feature;

use App\Models\Contador;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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

        if (!Contador::where('user_visita', 'GLOBAL')->exists()) {
            Contador::create([
                'user_visita'  => 'GLOBAL',
                'visitas'      => 1,
                'fecha_visita' => date('Y-m-d'),
            ]);
        }
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
