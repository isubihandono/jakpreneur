<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefPermohonanHakiPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_permohonan_haki_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_sertifikasi')->unsigned()->nullable();
            $table->foreign('id_sertifikasi')->references('id')->on('ref_sertifikasi')->onDelete('cascade');
            $table->string('nama_peserta');
            $table->string('nik');
            $table->string('nama_fasilitas');
            $table->string('nomor_sertifikat_diklat');
            $table->string('nomor_permohonan_haki');
            $table->date('tanggal_permohonan')->nullable();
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
        Schema::dropIfExists('ref_permohonan_haki_peserta');
    }
}
