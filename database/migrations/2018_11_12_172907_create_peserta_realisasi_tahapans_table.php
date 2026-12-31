<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaRealisasiTahapansTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    //tambahkan media untuk upload bukti aktifitas telah dikerjakan
    Schema::create('peserta_realisasi_tahapan', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('peserta_tahapan_id')->unsigned();
      $table->foreign('peserta_tahapan_id')->references('id')->on('peserta_tahapan')->onDelete('cascade');
      $table->integer('aktifitas_tahapan_id')->unsigned();
      $table->foreign('aktifitas_tahapan_id')->references('id')->on('ref_aktifitas_tahapan')->onDelete('cascade');
      $table->datetime('rencana')->nullable();
      $table->datetime('realisasi')->nullable();
      $table->string('status')->default('belum mulai');  //idle:belum mulai, ongoing: dalam proses, done: selesai
      $table->text('keterangan')->nullable();
      $table->timestamps();

      $table->unique(['peserta_tahapan_id','aktifitas_tahapan_id'],'idx_pt_at');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('peserta_realisasi_tahapan');
  }
}
