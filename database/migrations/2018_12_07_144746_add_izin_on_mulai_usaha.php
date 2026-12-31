<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIzinOnMulaiUsaha extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('profil_mulai_usaha', function (Blueprint $table) {
      $table->integer('jenis_perizinan_id')->unsigned()->nullable();
      $table->foreign('jenis_perizinan_id')->references('id')->on('ref_jenis_perizinan');
      $table->boolean('punya_usaha')->default(false);
      $table->string('nomor_perizinan')->nullable();
      $table->double('omzet_target')->nullable();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('profil_mulai_usaha', function (Blueprint $table) {
            //
    });
  }
}
