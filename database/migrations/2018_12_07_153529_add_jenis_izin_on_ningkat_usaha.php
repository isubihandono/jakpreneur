<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddJenisIzinOnNingkatUsaha extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('profil_meningkatkan_usaha', function (Blueprint $table) {
      $table->integer('jenis_perizinan_id')->unsigned()->nullable();
      $table->foreign('jenis_perizinan_id')->references('id')->on('ref_jenis_perizinan');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('profil_meningkatkan_usaha', function (Blueprint $table) {
            //
    });
  }
}
