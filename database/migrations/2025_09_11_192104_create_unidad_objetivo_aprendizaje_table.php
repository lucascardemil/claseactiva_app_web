<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('unidad_objetivo_aprendizaje', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_unidad');
            $table->unsignedBigInteger('id_objetivo_aprendizaje');
            $table->foreign('id_unidad')->references('id_unidad')->on('unidades');
            $table->foreign('id_objetivo_aprendizaje')->references('id_objetivo_aprendizaje')->on('objetivos_aprendizaje');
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
        Schema::dropIfExists('unidad_objetivo_aprendizaje');
    }
};
