<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefPnpbPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_pnpb_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_sertifikasi')->unsigned()->nullable();
            $table->foreign('id_sertifikasi')->references('id')->on('ref_sertifikasi')->onDelete('cascade');
            $table->string('nama_peserta');
            $table->string('nik');
            $table->string('nama_fasilitas');
            $table->string('nomor_cppob');
            $table->date('tanggal_terbit')->nullable();
            $table->date('tanggal_uji_lab')->nullable();
            $table->date('tanggal_pembayaran')->nullable();
            $table->string('nomor_bukti_pembayaran');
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
        Schema::dropIfExists('ref_pnpb_peserta');
    }
}
