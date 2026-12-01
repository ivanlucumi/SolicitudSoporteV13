<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Cargos
        if (!Schema::hasTable('cargos')) {
            Schema::create('cargos', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('despacho_judicial_id', 50)->nullable()->index();
                $table->string('codigo_cargo', 50)->nullable()->index();
                $table->string('codigo_cargo_nomina', 50)->nullable();
                $table->text('codigo_registro_elegibles')->nullable();
                $table->string('nombre_cargo', 255)->default('SIN CARGO');
                $table->string('grado', 50)->nullable();
                $table->text('acogimiento')->nullable();
                $table->string('id_ocurrencia_titular', 100)->nullable();
                $table->date('fecha_inicial_vinculacion')->nullable();
                $table->string('estado_actual', 100)->nullable();
                $table->string('estado_actual_propiedad', 100)->nullable();
                $table->string('estado_actual_provisionalidad', 100)->nullable();
                $table->timestamps();
            });
        }

        // 2. Escalafon
        if (!Schema::hasTable('escalafon')) {
            Schema::create('escalafon', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->text('novedad')->nullable();
                $table->string('tipo_acto', 100)->nullable();
                $table->string('numero_acto', 100)->nullable();
                $table->date('fecha_acto')->nullable();
                $table->text('entidad')->nullable();
                $table->text('convocatoria')->nullable();
                $table->string('estado_actual', 100)->nullable();
                $table->timestamps();
            });
        }

        // 3. Posesiones
        if (!Schema::hasTable('posesiones')) {
            Schema::create('posesiones', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->text('tipo_nombramiento')->nullable();
                $table->text('tipo_acto_adtivo')->nullable();
                $table->text('no_acto_adtivo')->nullable();
                $table->date('fecha_acto_administrativo')->nullable();
                $table->date('fecha_posesion')->nullable();
                $table->timestamps();
            });
        }

        // 4. Licencias
        if (!Schema::hasTable('licencias')) {
            Schema::create('licencias', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->text('no_resolucion')->nullable();
                $table->date('fecha')->nullable();
                $table->text('tiempo')->nullable();
                $table->text('tipo_licencia')->nullable();
                $table->date('fecha_inicio')->nullable();
                $table->date('fecha_fin')->nullable();
                $table->timestamps();
            });
        }

        // 5. Escalafon Registros
        if (!Schema::hasTable('escalafon_registros')) {
            Schema::create('escalafon_registros', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('cargo_id')->nullable()->index();
                $table->unsignedBigInteger('persona_propietario_id')->nullable()->index();
                $table->unsignedBigInteger('persona_provisional_id')->nullable()->index();
                $table->unsignedBigInteger('escalafon_id')->nullable()->index();
                $table->unsignedBigInteger('posesion_id')->nullable()->index();
                $table->unsignedBigInteger('licencia_id')->nullable()->index();
                $table->date('fecha_posesion_provisional')->nullable();
                $table->text('act_csjvac')->nullable();
                $table->string('estado_actual', 100)->nullable();
                $table->text('reporte_lista')->nullable();
                $table->text('observaciones')->nullable();
                $table->text('comentarios')->nullable();
                $table->string('estado', 50)->default('activo');
                $table->timestamps();
            });
        }

        // 6. Notas Escalafon
        if (!Schema::hasTable('notas_escalafon')) {
            Schema::create('notas_escalafon', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('escalafon_registro_id')->index();
                $table->string('tipo', 50);
                $table->text('notas')->nullable();
                $table->timestamps();
            });
        }

        // 7. Observaciones Escalafon
        if (!Schema::hasTable('observaciones_escalafon')) {
            Schema::create('observaciones_escalafon', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('escalafon_registro_id')->index();
                $table->string('tipo', 50);
                $table->text('observaciones')->nullable();
                $table->timestamps();
            });
        }

        // 8. Campo genero en empleados si no existe
        if (Schema::hasTable('empleados') && !Schema::hasColumn('empleados', 'genero')) {
            Schema::table('empleados', function (Blueprint $table) {
                $table->string('genero', 20)->nullable()->after('lastnameE');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('observaciones_escalafon');
        Schema::dropIfExists('notas_escalafon');
        Schema::dropIfExists('escalafon_registros');
        Schema::dropIfExists('licencias');
        Schema::dropIfExists('posesiones');
        Schema::dropIfExists('escalafon');
        Schema::dropIfExists('cargos');

        if (Schema::hasTable('empleados') && Schema::hasColumn('empleados', 'genero')) {
            Schema::table('empleados', function (Blueprint $table) {
                $table->dropColumn('genero');
            });
        }
    }
};
