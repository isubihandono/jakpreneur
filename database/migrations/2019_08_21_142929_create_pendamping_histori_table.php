<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePendampingHistoriTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('pendamping_histori', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('pendamping_id')->unsigned();
      $table->foreign('pendamping_id')->references('id')->on('profil_pendamping');
      $table->integer('kasatpel_id')->unsigned()->nullable(); //kasatpel
      $table->foreign('kasatpel_id')->references('id')->on('profil_kasatpel');
      $table->date('tgl_mulai');
      $table->date('tgl_selesai');
      $table->string('kode_skpd');
      $table->foreign('kode_skpd')->references('kode')->on('ref_skpd');
      $table->text('keterangan')->nullable();
      $table->integer('inputer_id')->unsigned()->nullable();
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
    Schema::dropIfExists('pendamping_histori');
  }
}
