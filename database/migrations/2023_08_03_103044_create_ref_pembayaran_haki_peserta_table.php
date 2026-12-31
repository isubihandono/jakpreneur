<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefPembayaranHakiPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_pembayaran_haki_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_sertifikasi')->unsigned()->nullable();
            $table->foreign('id_sertifikasi')->references('id')->on('ref_sertifikasi')->onDelete('cascade');
            $table->string('nama_peserta')->nullable();
            $table->string('nik')->nullable();
            $table->string('nama_fasilitas')->nullable();
            $table->string('nomor_sertifikat_diklat')->nullable();
            $table->string('nomor_permohonan_haki')->nullable();
            $table->date('tanggal_permohonan')->nullable();
            $table->string('nomor_resi');
            $table->date('tanggal_pembayaran')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status')->nullable();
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
        Schema::dropIfExists('ref_pembayaran_haki_peserta');
    }
}
