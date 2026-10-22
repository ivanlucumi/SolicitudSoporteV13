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
        Schema::table('estado_expedientes', function (Blueprint $table) {
            if (!Schema::hasColumn('estado_expedientes', 'expediente_padre_id')) {
                $table->unsignedBigInteger('expediente_padre_id')->nullable()->after('estado')->index();
            }
            if (!Schema::hasColumn('estado_expedientes', 'fecha_unificacion')) {
                $table->timestamp('fecha_unificacion')->nullable()->after('expediente_padre_id');
            }
            if (!Schema::hasColumn('estado_expedientes', 'unificado_por')) {
                $table->string('unificado_por', 200)->nullable()->after('fecha_unificacion');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('estado_expedientes', function (Blueprint $table) {
            if (Schema::hasColumn('estado_expedientes', 'unificado_por')) {
                $table->dropColumn('unificado_por');
            }
            if (Schema::hasColumn('estado_expedientes', 'fecha_unificacion')) {
                $table->dropColumn('fecha_unificacion');
            }
            if (Schema::hasColumn('estado_expedientes', 'expediente_padre_id')) {
                $table->dropColumn('expediente_padre_id');
            }
        });
    }
};
