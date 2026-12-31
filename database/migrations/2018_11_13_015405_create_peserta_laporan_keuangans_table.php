<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaLaporanKeuangansTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('peserta_laporan_keuangan', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('peserta_id')->unsigned();
      $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
      $table->integer('peserta_kelompok_sasaran_id')->unsigned();  //id tahapan dimana peserta tersebut membuat laporan keuangan (tahapan pelaporan keuangan)
      $table->foreign('peserta_kelompok_sasaran_id')->references('id')->on('peserta_kelompok_sasaran');
      $table->integer('bulan');
      $table->integer('tahun');
      $table->double('nilai_aset')->nullable();
      $table->double('nilai_kewajiban')->nullable();
      $table->double('nilai_modal')->nullable();
      $table->double('saldo_laba_total')->nullable();
      $table->text('keterangan')->nullable();
      $table->timestamps();

      $table->unique(['peserta_kelompok_sasaran_id','tahun','bulan'], 'idx_pks_pt_t_b');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('peserta_laporan_keuangan');
  }
}
