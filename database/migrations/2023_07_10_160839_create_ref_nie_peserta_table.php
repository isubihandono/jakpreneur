<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefNiePesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_nie_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nomor_izin_edar');
            $table->integer('id_sertifikasi')->unsigned();
            $table->foreign('id_sertifikasi')->references('id')->on('ref_sertifikasi')->onDelete('cascade');
            $table->string('nama_peserta')->nullable();
            $table->string('nik')->nullable();
            $table->string('nama_fasilitas')->nullable();
            $table->string('nomor_cppob')->nullable();
            $table->date('tanggal_uji_lab')->nullable();
            $table->date('tanggal_pembayaran')->nullable();
            $table->string('nomor_bukti_pembayaran')->nullable();
            $table->date('tanggal_terbit_sertifikat')->nullable();
            $table->date('tanggal_kadaluarsa_sertifikat')->nullable();
            $table->string('jenis_pangan')->nullable();
            $table->string('nama_dagang')->nullable();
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
        Schema::dropIfExists('ref_nie_peserta');
    }
}
