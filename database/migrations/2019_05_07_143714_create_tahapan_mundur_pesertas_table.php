<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTahapanMundurPesertasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tahapan_mundur_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('tahapan_mundur_id')->unsigned(); //tahapan_mundur
            $table->foreign('tahapan_mundur_id')->references('id')->on('tahapan_mundur');
            $table->integer('peserta_id')->unsigned();
            $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
            $table->integer('tahapan_dari')->unsigned();
            $table->foreign('tahapan_dari')->references('id')->on('ref_tahapan');
            $table->integer('tahapan_ke')->unsigned();
            $table->foreign('tahapan_ke')->references('id')->on('ref_tahapan');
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
        Schema::dropIfExists('tahapan_mundur_peserta');
    }
}
