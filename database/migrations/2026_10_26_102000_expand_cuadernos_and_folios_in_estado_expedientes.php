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
            DB::statement("ALTER TABLE estado_expedientes MODIFY cuadernos VARCHAR(255) NULL");
            DB::statement("ALTER TABLE estado_expedientes MODIFY folios VARCHAR(255) NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('estado_expedientes')) {
            DB::statement("ALTER TABLE estado_expedientes MODIFY cuadernos VARCHAR(100) NULL");
            DB::statement("ALTER TABLE estado_expedientes MODIFY folios VARCHAR(60) NOT NULL");
        }
    }
};
