<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('ingreso_britilana_solicitudes')) {
            DB::statement('ALTER TABLE ingreso_britilana_solicitudes MODIFY fecha_ingreso DATE NULL DEFAULT NULL');

            Schema::table('ingreso_britilana_solicitudes', function (Blueprint $table) {
                if (!Schema::hasColumn('ingreso_britilana_solicitudes', 'fecha_asignada_at')) {
                    $table->dateTime('fecha_asignada_at')->nullable()->after('fecha_ingreso');
                }
                if (!Schema::hasColumn('ingreso_britilana_solicitudes', 'fecha_asignada_por')) {
                    $table->string('fecha_asignada_por', 255)->nullable()->after('fecha_asignada_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('ingreso_britilana_solicitudes')) {
            Schema::table('ingreso_britilana_solicitudes', function (Blueprint $table) {
                if (Schema::hasColumn('ingreso_britilana_solicitudes', 'fecha_asignada_por')) {
                    $table->dropColumn('fecha_asignada_por');
                }
                if (Schema::hasColumn('ingreso_britilana_solicitudes', 'fecha_asignada_at')) {
                    $table->dropColumn('fecha_asignada_at');
                }
            });
        }
    }
};
