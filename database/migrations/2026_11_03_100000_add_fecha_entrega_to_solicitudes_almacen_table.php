<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     * En la tabla solicitudes_almacen el campo oficial es fecha_respuesta.
     */
    public function up(): void
    {
        // No-op: la columna oficial en solicitudes_almacen es fecha_respuesta
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op
    }
};
