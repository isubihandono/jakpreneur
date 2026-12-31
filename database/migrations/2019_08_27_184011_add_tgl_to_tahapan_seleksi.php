<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTglToTahapanSeleksi extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('ref_tahapan_seleksi', function (Blueprint $table) {
      $table->datetime('tgl_mulai')->nullable();
      $table->datetime('tgl_selesai')->nullable();
      $table->datetime('tgl_pengumuman')->nullable();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('ref_tahapan_seleksi', function (Blueprint $table) {
      //
    });
  }
}
