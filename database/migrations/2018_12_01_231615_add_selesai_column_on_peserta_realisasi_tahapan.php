<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSelesaiColumnOnPesertaRealisasiTahapan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('peserta_realisasi_tahapan', function (Blueprint $table) {
          $table->boolean('selesai')->default(false); //mark as done
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('peserta_realisasi_tahapan', function (Blueprint $table) {
            //
        });
    }
}
