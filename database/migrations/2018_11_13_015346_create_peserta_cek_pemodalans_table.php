<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaCekPemodalansTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    //kedepan akan di cek ke web service bank dki
    Schema::create('peserta_pemodalan', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('peserta_id')->unsigned();
      $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
      $table->integer('peserta_kelompok_sasaran_id')->unsigned();  //id tahapan dimana peserta tersebut membuat laporan keuangan (tahapan pelaporan keuangan)
      $table->foreign('peserta_kelompok_sasaran_id')->references('id')->on('peserta_kelompok_sasaran');
      $table->integer('bulan');  //bulan terima modal
      $table->integer('tahun');  //tahun terima modal
      $table->double('nilai_modal');
      $table->string('asal_modal'); //pihak pemberi pinjaman/modal
      $table->text('keterangan')->nullable();
      $table->string('status')->default('menunggu'); //menunggu: belum diverifikasi ke bank dki, terverifikasi, tidak valid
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
    Schema::dropIfExists('peserta_pemodalan');
  }
}
