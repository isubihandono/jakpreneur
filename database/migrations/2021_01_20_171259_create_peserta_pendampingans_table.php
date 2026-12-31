<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPendampingansTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('peserta_pendampingan', function (Blueprint $table) {
      $table->increments('id');
      $table->bigInteger('peserta_id');
      $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
      $table->bigInteger('pendampingan_id');
      $table->foreign('pendampingan_id')->references('id')->on('ref_pendampingan');
      $table->string('status_absensi')->default('menunggu'); //menunggu, hadir, absen
      $table->string('catatan',3999)->nullable(); //catatan dari pendamping jika ada
      $table->bigInteger('created_by')->unsigned();
      $table->foreign('created_by')->references('id')->on('users');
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
    Schema::dropIfExists('peserta_pendampingan');
  }
}
