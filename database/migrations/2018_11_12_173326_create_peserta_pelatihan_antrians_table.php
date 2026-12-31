<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPelatihanAntriansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_pelatihan_antrians', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_id')->unsigned(); //peserta
            $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
            $table->integer('pelatihan_id')->unsigned(); //pelatihan
            $table->foreign('pelatihan_id')->references('id')->on('ref_pelatihan');
            $table->integer('pelatihan_angkatan_id')->unsigned()->nullable(); //pelatihan angkatan
            $table->foreign('pelatihan_angkatan_id')->references('id')->on('ref_pelatihan_angkatan')->onDelete('cascade');
            $table->integer('urutan');  //urutan antrian
            $table->timestamps();

            $table->unique(['peserta_id','pelatihan_angkatan_id'], 'idx_p_pa');
            $table->unique(['peserta_id','pelatihan_id'], 'idx_ppa_pipi');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('peserta_pelatihan_antrians');
    }
}
