<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaKelompokSasaransTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('peserta_kelompok_sasaran', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('peserta_id')->unsigned();
      $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
      $table->integer('kelompok_sasaran_id')->unsigned();
      $table->foreign('kelompok_sasaran_id')->references('id')->on('ref_kelompok_sasaran');
      $table->integer('periode'); //tahun ikut program tersebut
      $table->boolean('active')->default(true);
      $table->string('status')->default('ongoing'); //status kepesertaan di tiap program yg diikuti. ongoing, suspended, canceled, done
      $table->morphs('profil'); //profil dari tiap program: mulai_usaha, mencari kerja, meningkatkan usaha
      $table->timestamps();

      $table->unique(['peserta_id','kelompok_sasaran_id'],'idx_pks_p_ks');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('peserta_kelompok_sasaran');
  }
}
