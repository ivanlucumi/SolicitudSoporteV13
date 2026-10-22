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
        if (Schema::hasTable('ingreso_britilana_solicitudes')) {
            Schema::table('ingreso_britilana_solicitudes', function (Blueprint $table) {
                if (!Schema::hasColumn('ingreso_britilana_solicitudes', 'token_firma')) {
                    $table->string('token_firma', 64)->nullable()->index()->after('codigo_solicitud');
                }
            });
        }

        if (Schema::hasTable('ingreso_britilana_expedientes')) {
            Schema::table('ingreso_britilana_expedientes', function (Blueprint $table) {
                if (!Schema::hasColumn('ingreso_britilana_expedientes', 'entregado')) {
                    $table->string('entregado', 5)->default('SI')->after('fecha_archivo');
                }
                if (!Schema::hasColumn('ingreso_britilana_expedientes', 'observaciones')) {
                    $table->text('observaciones')->nullable()->after('entregado');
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
                if (Schema::hasColumn('ingreso_britilana_solicitudes', 'token_firma')) {
                    $table->dropColumn('token_firma');
                }
            });
        }

        if (Schema::hasTable('ingreso_britilana_expedientes')) {
            Schema::table('ingreso_britilana_expedientes', function (Blueprint $table) {
                if (Schema::hasColumn('ingreso_britilana_expedientes', 'observaciones')) {
                    $table->dropColumn('observaciones');
                }
                if (Schema::hasColumn('ingreso_britilana_expedientes', 'entregado')) {
                    $table->dropColumn('entregado');
                }
            });
        }
    }
};
