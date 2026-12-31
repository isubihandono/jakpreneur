<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPksIdOnKatalogUsaha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('katalog_usaha', function (Blueprint $table) {
          $table->integer('peserta_kelompok_sasaran_id')->unsigned();
          $table->foreign('peserta_kelompok_sasaran_id')->references('id')->on('peserta_kelompok_sasaran');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('katalog_usaha', function (Blueprint $table) {
            //
        });
    }
}
