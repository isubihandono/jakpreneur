<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilMulaiUsahasTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    //isian tidak wajib diisi karena mulai usaha
    Schema::create('profil_mulai_usaha', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('jenis_usaha_id')->unsigned()->nullable();
      $table->foreign('jenis_usaha_id')->references('id')->on('ref_jenis_usaha')->onDelete('set null');
      $table->string('nama_usaha')->nullable();
      $table->double('omzet_perbulan')->nullable();
      $table->string('komunitas')->nullable();  //komunitas penggerak wirausaha
      $table->string('npwp')->nullable();
      $table->integer('dinas_pembina_id')->unsigned()->nullable();  //referensi ke dinas/suku dinas
      $table->text('keterangan')->nullable();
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
    Schema::dropIfExists('profil_mulai_usaha');
  }
}
