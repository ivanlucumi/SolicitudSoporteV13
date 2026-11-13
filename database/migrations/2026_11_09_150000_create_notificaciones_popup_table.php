<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('notificaciones_popup')) {
            Schema::create('notificaciones_popup', function (Blueprint $table) {
                $table->id();
                $table->string('titulo', 200);
                $table->text('contenido')->nullable();
                $table->string('imagen', 255)->nullable();
                $table->string('documento', 255)->nullable();
                $table->string('documento_nombre_original', 255)->nullable();
                $table->string('url_enlace', 255)->nullable();
                $table->string('url_texto_boton', 80)->nullable()->default('Más Información');
                $table->boolean('activo')->default(true)->index();
                $table->boolean('mostrar_una_vez')->default(true);
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones_popup');
    }
};

