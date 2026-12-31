<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaTahapansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_tahapan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_id')->unsigned()->nullable();  //shortcut untuk baypass peserta_kelompok_sasaran
            $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
            $table->integer('peserta_kelompok_sasaran_id')->unsigned();
            $table->foreign('peserta_kelompok_sasaran_id')->references('id')->on('peserta_kelompok_sasaran')->onDelete('cascade');
            $table->integer('tahapan_id')->unsigned();  //harus sesuai dengan ref_kelompok_sasaran_tahapan
            $table->foreign('tahapan_id')->references('id')->on('ref_tahapan')->onDelete('cascade');
            $table->boolean('active')->default(true); //true jika tahapan sudah dimulai, false jika sudah selesai atau stop
            $table->string('status')->default('persiapan'); //status tiap tahapan:  persiapan (realisasi 0), realisasi/terealisasi (realisasi all), verifikasi/terverifikasi, validasi/tervalidasi
            $table->timestamps();

            $table->unique(['peserta_kelompok_sasaran_id','tahapan_id'], 'idx_pks_t');
          });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('peserta_tahapan');
    }
}
