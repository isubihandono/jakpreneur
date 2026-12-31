<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePendampingansTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('ref_pendampingan', function (Blueprint $table) {
      $table->increments('id');
      $table->string('nama');
      $table->string('cara')->default('offline'); //offline: tatap muka, online: video conference
      $table->string('lokasi', 512); //jika online diisi url / zoom id
      $table->string('keterangan', 3999)->nullable();
      $table->date('mulai');
      $table->date('selesai')->nullable();
      $table->integer('quota')->default(0);
      $table->bigInteger('skpd_id');
      $table->boolean('active')->default(true);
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
    Schema::dropIfExists('ref_pendampingan');
  }
}
