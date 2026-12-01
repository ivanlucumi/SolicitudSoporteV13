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
        // 1. Columnas de auditoría directa en estado_expedientes
        if (Schema::hasTable('estado_expedientes')) {
            Schema::table('estado_expedientes', function (Blueprint $table) {
                if (!Schema::hasColumn('estado_expedientes', 'creado_por_id')) {
                    $table->unsignedBigInteger('creado_por_id')->nullable()->after('creado_por')->index();
                }
                if (!Schema::hasColumn('estado_expedientes', 'editado_por')) {
                    $table->string('editado_por', 255)->nullable()->after('creado_por_id');
                }
                if (!Schema::hasColumn('estado_expedientes', 'editado_por_id')) {
                    $table->unsignedBigInteger('editado_por_id')->nullable()->after('editado_por')->index();
                }
            });
        }

        // 2. Tabla relacional de historial de auditoría de expedientes
        if (!Schema::hasTable('estado_expedientes_auditoria')) {
            Schema::create('estado_expedientes_auditoria', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('expediente_id')->index();
                $table->string('radicado', 100)->nullable()->index();
                $table->string('accion', 50)->index(); // CREACION, EDICION, UNIFICACION, PRESTAMO, DEVOLUCION
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('usuario_nombre', 255)->nullable();
                $table->longText('cambios')->nullable(); // JSON con campos modificados ['campo' => ['anterior' => ..., 'nuevo' => ...]]
                $table->string('ip', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('estado_expedientes_auditoria')) {
            Schema::dropIfExists('estado_expedientes_auditoria');
        }

        if (Schema::hasTable('estado_expedientes')) {
            Schema::table('estado_expedientes', function (Blueprint $table) {
                if (Schema::hasColumn('estado_expedientes', 'editado_por_id')) {
                    $table->dropColumn('editado_por_id');
                }
                if (Schema::hasColumn('estado_expedientes', 'editado_por')) {
                    $table->dropColumn('editado_por');
                }
                if (Schema::hasColumn('estado_expedientes', 'creado_por_id')) {
                    $table->dropColumn('creado_por_id');
                }
            });
        }
    }
};

