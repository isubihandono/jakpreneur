<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanMundursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pelatihan_mundur', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pelatihan_id')->unsigned(); //pelatihan
            $table->foreign('pelatihan_id')->references('id')->on('ref_pelatihan');
            $table->integer('pelatihan_angkatan_id')->unsigned(); //pelatihan angkatan
            $table->foreign('pelatihan_angkatan_id')->references('id')->on('ref_pelatihan_angkatan');
            $table->integer('jenis_tanggal')->unsigned(); //jenis tanggal pelatihan
            $table->foreign('jenis_tanggal')->references('id')->on('ref_jenis_tanggal_pelatihan');
            $table->date('tanggal1a')->nullable();
            $table->date('tanggal2a')->nullable();
            $table->date('tanggal1');
            $table->date('tanggal2');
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
        Schema::dropIfExists('pelatihan_mundur');
    }
}
