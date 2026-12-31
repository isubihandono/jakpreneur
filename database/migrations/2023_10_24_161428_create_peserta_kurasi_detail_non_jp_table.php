<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaKurasiDetailNonJpTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_kurasi_detail_non_jp', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('peserta_kurasi_id')->unsigned()->comment('id peserta dari peserta_kurasi');
            $table->foreign('peserta_kurasi_id')->references('id')->on('peserta_kurasi_non_jp')->onDelete('cascade');

            $table->integer('kualitas_produk')->nullable();
            $table->text('catatan_kualitas_produk')->nullable();
            $table->integer('rasa_produk')->nullable();
            $table->text('catatan_rasa_produk')->nullable();
            $table->string('kepemilikan_dapur')->nullable();
            $table->integer('penampilan_produk')->nullable();
            $table->text('catatan_penampilan_produk')->nullable();
            $table->integer('packaging')->nullable();
            $table->text('catatan_packaging')->nullable();
            $table->string('bahan_baku')->nullable();
            $table->string('ramah_lingkungan')->nullable();
            $table->string('konsep_produk')->nullable();
            $table->string('kontinuitas_produksi')->nullable();
            $table->string('memiliki_qris')->nullable();
            $table->string('legalitas_usaha')->nullable();
            $table->string('branding_storage_pemasaran')->nullable();
            $table->string('aktivitas_medsos')->nullable();
            $table->string('pernah_jumat_beli_lokal')->nullable();
            $table->string('acara_tersebut')->nullable();
            $table->string('catatan_khusus')->nullable();

            $table->datetime('tgl_kurasi')->nullable();
            $table->integer('dikurasi_oleh')->nullable()->comment('id kurator yg melakukan kurasi dari profil_kurator');
            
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
        Schema::dropIfExists('peserta_kurasi_detail_non_jp');
    }
}
