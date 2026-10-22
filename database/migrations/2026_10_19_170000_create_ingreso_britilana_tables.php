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
        if (!Schema::hasTable('ingreso_britilana_solicitudes')) {
            Schema::create('ingreso_britilana_solicitudes', function (Blueprint $table) {
                $table->id();
                $table->string('codigo_solicitud', 40)->unique();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('cedula_usuario', 40)->nullable();
                $table->string('juzgado', 255);
                $table->string('email_usuario', 150);
                $table->string('sede', 100); // PALACIO DE JUSTICIA, BRITILANA BODEGA, BRITILANA EDIFICIO
                $table->date('fecha_ingreso');
                $table->string('cedula_empleado', 40);
                $table->string('nombre_empleado', 255);
                $table->string('personal_requerido', 255)->nullable();
                
                // Estados: SOLICITADO, EN_SALA, FINALIZADO, NO_ASISTIO
                $table->string('estado', 30)->default('SOLICITADO')->index();

                // Control Oficina Judicial - Implementos de Seguridad
                $table->unsignedBigInteger('control_ofj_user_id')->nullable();
                $table->string('control_ofj_nombre', 255)->nullable();
                $table->string('guantes', 5)->default('NO');
                $table->string('tapabocas', 5)->default('NO');
                $table->string('escalera', 5)->default('NO');
                $table->text('motivo_no_implementos')->nullable();

                // Ingreso
                $table->string('hora_entrada', 20)->nullable();
                $table->longText('firma_entrada')->nullable();
                $table->dateTime('fecha_registro_entrada')->nullable();

                // Salida
                $table->string('hora_salida', 20)->nullable();
                $table->longText('firma_salida')->nullable();
                $table->dateTime('fecha_registro_salida')->nullable();

                // Observaciones generales
                $table->text('observaciones')->nullable();

                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ingreso_britilana_expedientes')) {
            Schema::create('ingreso_britilana_expedientes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('solicitud_id')->index();
                $table->integer('item')->default(1);
                $table->string('radicacion', 23); // Obligatorio 23 dígitos
                $table->string('demandado', 255)->nullable();
                $table->string('demandante', 255)->nullable();
                $table->string('bodega', 100)->nullable();
                $table->string('caja_numero', 100)->nullable();
                $table->date('fecha_archivo')->nullable();
                $table->timestamps();

                $table->foreign('solicitud_id')
                      ->references('id')
                      ->on('ingreso_britilana_solicitudes')
                      ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingreso_britilana_expedientes');
        Schema::dropIfExists('ingreso_britilana_solicitudes');
    }
};
