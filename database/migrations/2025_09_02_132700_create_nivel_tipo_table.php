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
        Schema::create('nivel_tipo', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_nivel');
            $table->unsignedBigInteger('id_tipo');
            $table->foreign('id_nivel')->references('id_nivel')->on('niveles');
            $table->foreign('id_tipo')->references('id_tipo')->on('tipo_ensenanza');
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
        Schema::dropIfExists('nivel_tipo');
    }
};
