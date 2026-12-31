<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddJadwalPendaftaranOnRefEvents extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('ref_events', function (Blueprint $table) {
      $table->date('pendaftaran_mulai')->nullable();
      $table->date('pendaftaran_selesai')->nullable();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('ref_events', function (Blueprint $table) {
      $table->dropColumn('pendaftaran_mulai');
      $table->dropColumn('pendaftaran_selesai');
    });
  }
}
