<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaCekPerizinansTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('peserta_perizinan', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('peserta_id')->unsigned();
      $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
      $table->integer('peserta_kelompok_sasaran_id')->unsigned();
      $table->foreign('peserta_kelompok_sasaran_id')->references('id')->on('peserta_kelompok_sasaran');
      $table->integer('jenis_perizinan_id')->unsigned();
      $table->foreign('jenis_perizinan_id')->references('id')->on('ref_jenis_perizinan');
      $table->string('nama_usaha')->nullable();
      $table->string('alamat_usaha')->nullable();
      $table->string('nomor');  //nomor perizinan
      $table->string('nik')->nullable();  //nik untuk mengurus perizinan ke ptsp jika atas nama orang lain
      $table->string('status')->default('menunggu'); //menunggu: belum diverifikasi ke ptsp, terverifikasi, tidak valid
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
    Schema::dropIfExists('peserta_perizinan');
  }
}
