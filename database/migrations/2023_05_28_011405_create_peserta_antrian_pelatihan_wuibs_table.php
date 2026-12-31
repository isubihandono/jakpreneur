<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaAntrianPelatihanWuibsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_antrian_wuib', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_id')->unsigned();
            $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
            $table->integer('peserta_pelatihan_wuib_id')->unsigned();
            $table->foreign('peserta_pelatihan_wuib_id')->references('id')->on('peserta_pelatihan_wuib')->onDelete('cascade');
            $table->integer('pelatihan_wuib_id')->unsigned();
            $table->foreign('pelatihan_wuib_id')->references('id')->on('ref_pelatihan_wuib');
            $table->integer('pelatihan_wuib_angkatan_id')->unsigned()->nullable();
            $table->foreign('pelatihan_wuib_angkatan_id')->references('id')->on('ref_pelatihan_wuib_angkatan')->onDelete('cascade');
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
        Schema::dropIfExists('peserta_antrian_wuib');
    }
}
