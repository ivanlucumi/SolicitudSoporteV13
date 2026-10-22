<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contrasenas_dispositivos', function (Blueprint $table) {
            $table->id();
            $table->string('ciudad', 150)->index();
            $table->string('edificio', 150)->index();
            $table->string('piso', 100);
            $table->string('dispositivo', 150)->index();
            $table->string('ip', 50)->nullable()->index();
            $table->text('password'); // Contraseña encriptada en base de datos (AES-256)
            $table->text('observaciones')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contrasenas_dispositivos');
    }
};
