<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldPesertaIdOnTablePesertaPelatihanKolaborasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_pelatihan_kolaborasi', function (Blueprint $table) {
        $table->integer('peserta_id')->unsigned()->nullable();
        $table->foreign('peserta_id')->references('id')->on('profil_peserta');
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
