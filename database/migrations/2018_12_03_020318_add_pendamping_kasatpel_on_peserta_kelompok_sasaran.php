<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPendampingKasatpelOnPesertaKelompokSasaran extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
      //pindahkan pendamping dan kasatpel ke tabel ini
    Schema::table('peserta_kelompok_sasaran', function (Blueprint $table) {
      $table->integer('pendamping_id')->unsigned()->nullable(); //pendamping
      $table->foreign('pendamping_id')->references('id')->on('profil_pendamping');
      $table->integer('pendamping_pengganti_id')->unsigned()->nullable(); //pendamping pengganti, jika isi berarti pendamping_id adalah pendamping pengganti sementara
      $table->foreign('pendamping_pengganti_id')->references('id')->on('pendamping_pengganti');

      $table->integer('kasatpel_id')->unsigned()->nullable(); //kasatpel
      $table->foreign('kasatpel_id')->references('id')->on('profil_kasatpel');
      $table->integer('kasatpel_pengganti_id')->unsigned()->nullable(); //kasatpel pengganti, jika isi berarti kasatpel_id adalah kasatpel pengganti sementara
      $table->foreign('kasatpel_pengganti_id')->references('id')->on('kasatpel_pengganti');

    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('peserta_kelompok_sasaran', function (Blueprint $table) {
            //
    });
  }
}
