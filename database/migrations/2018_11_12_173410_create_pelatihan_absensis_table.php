<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanAbsensisTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('pelatihan_absensi', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('peserta_id')->unsigned(); //pelatihan
      $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
      $table->integer('pelatihan_angkatan_id')->nullable(); ;
      $table->integer('hari_total')->default(0);
      $table->integer('hari_masuk')->default(0);
      $table->string('status')->default('menunggu');  //menuggu: belum divalidasi, tervalidasi
      $table->timestamps();

      $table->unique(['peserta_id','pelatihan_angkatan_id'],'idx_pa_p_pa');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('pelatihan_absensi');
  }
}
