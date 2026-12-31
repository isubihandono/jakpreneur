<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPelatihanKolaborasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_pelatihan_kolaborasi', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('pelatihan_kolab_id')->unsigned()->nullable();
          $table->foreign('pelatihan_kolab_id')->references('id')->on('ref_pelatihan_kolaborator');
          $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('peserta_pelatihan_kolaborasi');
    }
}
