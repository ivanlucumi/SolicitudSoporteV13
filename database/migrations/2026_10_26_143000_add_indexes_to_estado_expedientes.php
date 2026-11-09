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
        if (Schema::hasTable('estado_expedientes')) {
            // Check existing indexes
            $existingIndexes = collect(DB::select("SHOW INDEX FROM estado_expedientes"))
                ->pluck('Key_name')
                ->unique()
                ->toArray();

            Schema::table('estado_expedientes', function (Blueprint $table) use ($existingIndexes) {
                if (!in_array('estado_expedientes_no_caja_index', $existingIndexes)) {
                    $table->index('no_caja', 'estado_expedientes_no_caja_index');
                }
                if (!in_array('estado_expedientes_delito_index', $existingIndexes)) {
                    $table->index('delito', 'estado_expedientes_delito_index');
                }
                if (!in_array('estado_expedientes_sede_index', $existingIndexes)) {
                    $table->index('sede', 'estado_expedientes_sede_index');
                }
                if (!in_array('estado_expedientes_radicado_index', $existingIndexes)) {
                    $table->index('radicado', 'estado_expedientes_radicado_index');
                }
                if (!in_array('estado_expedientes_ni_index', $existingIndexes)) {
                    $table->index('ni', 'estado_expedientes_ni_index');
                }
                if (!in_array('estado_expedientes_cedula_procesado_index', $existingIndexes)) {
                    $table->index('cedula_procesado', 'estado_expedientes_cedula_procesado_index');
                }
                if (!in_array('estado_expedientes_estado_index', $existingIndexes)) {
                    $table->index('estado', 'estado_expedientes_estado_index');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('estado_expedientes')) {
            Schema::table('estado_expedientes', function (Blueprint $table) {
                $table->dropIndex('estado_expedientes_no_caja_index');
                $table->dropIndex('estado_expedientes_delito_index');
                $table->dropIndex('estado_expedientes_sede_index');
                $table->dropIndex('estado_expedientes_radicado_index');
                $table->dropIndex('estado_expedientes_ni_index');
                $table->dropIndex('estado_expedientes_cedula_procesado_index');
                $table->dropIndex('estado_expedientes_estado_index');
            });
        }
    }
};
