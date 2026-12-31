<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanAngkatansTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('ref_pelatihan_angkatan', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('pelatihan_id')->unsigned(); //pelatihan
      $table->foreign('pelatihan_id')->references('id')->on('ref_pelatihan');
      $table->string('nama');
      $table->date('mulai');
      $table->date('selesai');
      $table->integer('kuota');
      $table->text('keterangan')->nullable();
      $table->boolean('active')->default(true);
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
    Schema::dropIfExists('pelatihan_angkatan');
  }
}
