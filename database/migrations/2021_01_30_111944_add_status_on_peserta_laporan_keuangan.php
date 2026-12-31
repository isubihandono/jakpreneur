<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusOnPesertaLaporanKeuangan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('peserta_laporan_keuangan', function (Blueprint $table) {
          $table->string('status')->default('menunggu');  //status menunggu, terverifikasi, tervalidasi
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('peserta_laporan_keuangan', function (Blueprint $table) {
            //
        });
    }
}
