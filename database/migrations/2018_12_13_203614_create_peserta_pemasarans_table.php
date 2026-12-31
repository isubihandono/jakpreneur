<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPemasaransTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('peserta_pemasaran', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('peserta_id')->unsigned();
      $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
      $table->integer('peserta_kelompok_sasaran_id')->unsigned();
      $table->foreign('peserta_kelompok_sasaran_id')->references('id')->on('peserta_kelompok_sasaran');
      $table->string('nama');
      $table->string('lokasi');
      $table->datetime('mulai');
      $table->datetime('selesai');
      $table->string('penyelenggara')->nullable();
      $table->text('keterangan')->nullable();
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
    Schema::dropIfExists('peserta_pemasaran');
  }
}
