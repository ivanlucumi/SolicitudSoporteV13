<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistorialImportacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historial_importaciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_archivo');
            $table->string('estado')->default('PENDIENTE'); // PENDIENTE, PROCESANDO, COMPLETADO, ERROR
            $table->integer('total_filas')->default(0);
            $table->integer('insertados')->default(0);
            $table->integer('omitidos')->default(0);
            $table->integer('fallas')->default(0);
            $table->text('ruta_reporte')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('mensaje_error')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historial_importaciones');
    }
}
