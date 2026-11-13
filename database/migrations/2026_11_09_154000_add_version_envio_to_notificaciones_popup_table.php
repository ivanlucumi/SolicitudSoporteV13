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
        if (Schema::hasTable('notificaciones_popup') && !Schema::hasColumn('notificaciones_popup', 'version_envio')) {
            Schema::table('notificaciones_popup', function (Blueprint $table) {
                $table->unsignedInteger('version_envio')->default(1)->after('mostrar_una_vez');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('notificaciones_popup') && Schema::hasColumn('notificaciones_popup', 'version_envio')) {
            Schema::table('notificaciones_popup', function (Blueprint $table) {
                $table->dropColumn('version_envio');
            });
        }
    }
};

