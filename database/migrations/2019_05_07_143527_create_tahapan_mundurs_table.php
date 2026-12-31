<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTahapanMundursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('tahapan_mundur', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pelatihan_id')->unsigned(); //pelatihan
            $table->foreign('pelatihan_id')->references('id')->on('ref_pelatihan');
            $table->integer('pelatihan_angkatan_id')->unsigned()->nullable(); //pelatihan
            $table->foreign('pelatihan_angkatan_id')->references('id')->on('ref_pelatihan_angkatan');
            $table->string('jenis_tahapan')->nullable();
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
        Schema::dropIfExists('tahapan_mundur');
    }
}
