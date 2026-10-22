<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Asegura que existan ambas tablas (password_resets de Laravel 8.5 y password_reset_tokens de Laravel 13)
     * para garantizar compatibilidad total en entornos compartidos.
     */
    public function up(): void
    {
        // 1. Asegurar tabla password_reset_tokens (Laravel 13 / 11)
        if (!Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        // 2. Asegurar tabla password_resets (Laravel 8.5 / 8.x)
        if (!Schema::hasTable('password_resets')) {
            Schema::create('password_resets', function (Blueprint $table) {
                $table->string('email')->index();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No eliminar para preservar compatibilidad de tokens en producción
    }
};
