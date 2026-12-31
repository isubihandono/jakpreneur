<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusAbsensiOnPesertaPelatihanKolaborasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('peserta_pelatihan_kolaborasi', function (Blueprint $table) {
          $table->string('status_absensi')->default('menunggu'); //menunggu, hadir, absen
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('peserta_pelatihan_kolaborasi', function (Blueprint $table) {
            //
        });
    }
}
