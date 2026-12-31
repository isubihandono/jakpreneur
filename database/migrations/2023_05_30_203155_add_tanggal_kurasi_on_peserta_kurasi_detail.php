<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTanggalKurasiOnPesertaKurasiDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::table('peserta_kurasi_detail', function (Blueprint $table) {
      $table->datetime('tgl_pelaksanaan_kurasi')->nullable()->comment('Tanggal pelaksanaan kurasi');
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('peserta_kurasi_detail', function (Blueprint $table) {
        $table->dropColumn('tgl_pelaksanaan_kurasi');
      });
    }
}
