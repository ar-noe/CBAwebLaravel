<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAulasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aulas', function (Blueprint $table) {
            $table->id();
            $table->string('numero_aula', 10);
            $table->tinyInteger('capacidad');
            $table->unsignedBigInteger('sucursal_id');
            $table->unsignedBigInteger('estado_aula_id');
            $table->foreign('sucursal_id')->references('id')->on('sucursals')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('estado_aula_id')->references('id')->on('estado_aulas')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('aulas');
    }
}
