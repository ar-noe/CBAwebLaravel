<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstudiantesInscritosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estudiantes_inscritos', function (Blueprint $table) {
            $table->id();
            $table->datetime('fecha_inscripcion');
            $table->unsignedBigInteger('modulo_impartido_id');
            $table->unsignedBigInteger('persona_id');
            $table->foreign('modulo_impartido_id')->references('id')->on('modulos_impartidos')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('persona_id')->references('id')->on('personas')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('estudiantes_inscritos');
    }
}
