<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePenilaianPendampingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('penilaian_pendamping', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pendamping_id')->unsigned();
            $table->foreign('pendamping_id')->references('id')->on('profil_pendamping')->onDelete('cascade');
            $table->integer('pertanyaan_id')->unsigned();
            $table->foreign('pertanyaan_id')->references('id')->on('penilaian_pertanyaan');
            $table->integer('histori_id')->unsigned();
            $table->foreign('histori_id')->references('id')->on('pendamping_histori')->onDelete('cascade');
            $table->integer('nilai');
            $table->text('catatan')->nullable();
            $table->integer('penilai_id')->unsigned()->nullable();
            $table->foreign('penilai_id')->references('id')->on('users');
            $table->unique(['histori_id','pertanyaan_id'],'unq_pp_histori'); //penilaian per histori pendamping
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
        Schema::dropIfExists('penilaian_pendamping');
    }
}
