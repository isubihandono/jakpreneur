<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanMundurPesertasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pelatihan_mundur_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pelatihan_mundur_id')->unsigned(); //pelatihan_mundur
            $table->foreign('pelatihan_mundur_id')->references('id')->on('pelatihan_mundur');
            $table->integer('peserta_id')->unsigned();
            $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
            $table->date('tanggal_asal')->nullable();
            $table->date('tanggal')->nullable();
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
        Schema::dropIfExists('pelatihan_mundur_peserta');
    }
}
