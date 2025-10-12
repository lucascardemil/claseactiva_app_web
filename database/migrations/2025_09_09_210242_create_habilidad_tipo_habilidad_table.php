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
        Schema::create('habilidad_tipo_habilidad', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_habilidad');
            $table->unsignedBigInteger('id_tipo_habilidad');
            $table->foreign('id_habilidad')->references('id_habilidad')->on('habilidades');
            $table->foreign('id_tipo_habilidad')->references('id_tipo_habilidad')->on('tipos_habilidad');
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
        Schema::dropIfExists('habilidad_tipo_habilidad');
    }
};
