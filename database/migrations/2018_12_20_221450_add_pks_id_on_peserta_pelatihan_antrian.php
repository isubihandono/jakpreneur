<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPksIdOnPesertaPelatihanAntrian extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('peserta_pelatihan_antrians', function (Blueprint $table) {
          $table->integer('peserta_kelompok_sasaran_id')->unsigned();
          $table->foreign('peserta_kelompok_sasaran_id')->references('id')->on('peserta_kelompok_sasaran')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('peserta_pelatihan_antrians', function (Blueprint $table) {
            //
        });
    }
}
