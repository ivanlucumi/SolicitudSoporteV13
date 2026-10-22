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
        Schema::table('contrasenas_dispositivos', function (Blueprint $table) {
            $table->string('tipo_dispositivo', 100)->nullable()->after('piso')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contrasenas_dispositivos', function (Blueprint $table) {
            $table->dropColumn('tipo_dispositivo');
        });
    }
};
