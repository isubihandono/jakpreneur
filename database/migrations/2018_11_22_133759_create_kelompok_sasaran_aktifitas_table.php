<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKelompokSasaranAktifitasTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('ref_kelompok_sasaran_aktifitas', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('kelompok_sasaran_id')->unsigned();
      $table->foreign('kelompok_sasaran_id')->references('id')->on('ref_kelompok_sasaran')->onDelete('cascade');
      $table->integer('tahapan_id')->unsigned();
      $table->foreign('tahapan_id')->references('id')->on('ref_tahapan');
      $table->integer('aktifitas_id')->unsigned();
      $table->foreign('aktifitas_id')->references('id')->on('ref_aktifitas_tahapan')->onDelete('cascade');
      $table->integer('urutan')->default(0);  //urutan jika tidak mau buat beda dengan yg di aktifitas
      $table->timestamps();

      $table->unique(['kelompok_sasaran_id','aktifitas_id'], 'idx_ks_a');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('ref_kelompok_sasaran_aktifitas');
  }
}
