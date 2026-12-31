<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRekrutmenTahapanTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('rekrutmen_tahapan', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('seleksi_id')->unsigned();
      $table->foreign('seleksi_id')->references('id')->on('rekrutmen_seleksi')->onDelete('cascade');
      $table->integer('tahapan_seleksi_id')->unsigned();
      $table->foreign('tahapan_seleksi_id')->references('id')->on('ref_tahapan_seleksi');
      $table->text('keterangan')->nullable();
      $table->datetime('tgl_mulai');
      $table->datetime('tgl_selesai');
      $table->datetime('tgl_pengumuman');
      $table->integer('urutan');  //dari ref_tahapan_seleksi sesuai nama tahapan yang dipilih
      $table->integer('inputer_id')->unsigned()->nullable();  //user yang menginput data tahapan
      $table->foreign('inputer_id')->references('id')->on('users');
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
    Schema::dropIfExists('rekrutmen_tahapan');
  }
}
