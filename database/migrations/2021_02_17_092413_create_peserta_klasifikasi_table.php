<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePesertaKlasifikasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_klasifikasi', function (Blueprint $table) {
          $table->increments('id');
          $table->increments('peserta_id');
          $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
          $table->increments('klasifikasi_id');
          $table->integer('tahun');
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
        Schema::dropIfExists('peserta_klasifikasi');
    }
}
