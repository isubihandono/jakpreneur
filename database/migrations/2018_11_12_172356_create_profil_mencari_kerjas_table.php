<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilMencariKerjasTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('profil_mencari_kerja', function (Blueprint $table) {
      $table->increments('id');
      $table->string('pendidikan')->nullable(); //jenjang pendidikan
      $table->string('sekolah')->nullable();  //nama sekolah/universitas
      $table->string('jurusan')->nullable();
      $table->integer('tahun_lulus')->nullable();
      $table->string('ijazah')->nullable(); //nomor ijazah
      $table->text('keahlian')->nullable(); //keahlian inti
      $table->string('minat')->nullable();  //bidang kerja yang diminati
      $table->string('waktu_kerja')->nullable();  //full time, part time, honor
      $table->string('komunitas')->nullable();
      $table->string('npwp')->nullable();
      $table->string('bpjs')->nullable(); //nomor bpjs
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
    Schema::dropIfExists('profil_mencari_kerja');
  }
}
