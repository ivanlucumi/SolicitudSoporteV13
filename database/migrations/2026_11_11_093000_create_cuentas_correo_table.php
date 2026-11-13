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
        if (! Schema::hasTable('cuentas_correo')) {
            Schema::create('cuentas_correo', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 120);
                $table->string('codigo', 60)->unique();
                $table->string('proveedor', 30)->index(); // amazon_ses | hosting | office365 | smtp_custom
                $table->string('host', 190);
                $table->unsignedInteger('port')->default(587);
                $table->string('encryption', 15)->nullable(); // tls | ssl | null
                $table->string('username', 190)->nullable();
                $table->text('password')->nullable();
                $table->string('aws_region', 40)->nullable();
                $table->string('aws_access_key', 120)->nullable();
                $table->text('aws_secret_key')->nullable();
                $table->string('from_address', 190);
                $table->string('from_name', 150);
                $table->string('reply_to_address', 190)->nullable();
                $table->boolean('forzar_remitente')->default(true);
                $table->boolean('activo')->default(true)->index();
                $table->boolean('es_principal')->default(false)->index();
                $table->boolean('es_respaldo')->default(false)->index();
                $table->unsignedInteger('prioridad')->default(10)->index();
                $table->boolean('ultima_prueba_ok')->nullable();
                $table->timestamp('ultima_prueba_at')->nullable();
                $table->text('ultima_prueba_mensaje')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('registro_correos')) {
            Schema::table('registro_correos', function (Blueprint $table) {
                if (! Schema::hasColumn('registro_correos', 'cuenta_correo_id')) {
                    $table->unsignedBigInteger('cuenta_correo_id')->nullable()->index()->after('ficha_id');
                }
                if (! Schema::hasColumn('registro_correos', 'mailer_usado')) {
                    $table->string('mailer_usado', 80)->nullable()->after('estado');
                }
                if (! Schema::hasColumn('registro_correos', 'remitente_usado')) {
                    $table->string('remitente_usado', 190)->nullable()->after('mailer_usado');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('registro_correos')) {
            Schema::table('registro_correos', function (Blueprint $table) {
                foreach (['remitente_usado', 'mailer_usado', 'cuenta_correo_id'] as $col) {
                    if (Schema::hasColumn('registro_correos', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        Schema::dropIfExists('cuentas_correo');
    }
};

