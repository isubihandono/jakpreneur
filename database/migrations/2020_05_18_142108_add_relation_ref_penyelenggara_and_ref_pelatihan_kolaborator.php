<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRelationRefPenyelenggaraAndRefPelatihanKolaborator extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_pelatihan_kolaborator', function (Blueprint $table) {
        $table->integer('nama_penyelenggara')->unsigned()->nullable()->change();
        $table->foreign('nama_penyelenggara')->references('id')->on('ref_penyelenggara');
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
