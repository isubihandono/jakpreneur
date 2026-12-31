<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPesertaPelatihanIdToPelatihanAbsensi extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('pelatihan_absensi', function (Blueprint $table) {
      $table->integer('peserta_pelatihan_id')->unsigned();
      $table->foreign('peserta_pelatihan_id')->references('id')->on('peserta_pelatihan')->onDelete('cascade');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('pelatihan_absensi', function (Blueprint $table) {
            //
    });
  }
}
