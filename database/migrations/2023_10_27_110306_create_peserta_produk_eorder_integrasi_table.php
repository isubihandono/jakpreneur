<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaProdukEorderIntegrasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_produk_eorder_integrasi', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_eorder_id', 10)->nullable();
            $table->string('nama_produk')->nullable();
            $table->string('kategori_usaha')->nullable();
            $table->string('ketersediaan')->nullable();
            $table->string('asal_produk')->nullable();
            $table->string('sku_produk')->nullable();
            $table->integer('panjang_dimensi', 10)->nullable();
            $table->integer('lebar_dimensi', 10)->nullable();
            $table->integer('tinggi_dimensi', 10)->nullable();
            $table->string('bahan')->nullable();
            $table->float('harga_jual')->nullable();
            $table->string('satuan')->nullable();
            $table->string('minimal_pesan')->nullable();
            $table->string('maksimal_pesan')->nullable();
            $table->string('ramah_lingkungan')->nullable();
            $table->string('jamuan_pimpinan')->nullable();
            $table->string('pesanan_dadakan')->nullable();
            $table->string('produk_halal')->nullable();
            $table->string('deskripsi_produk', 255)->nullable();
            $table->string('logo_produk')->nullable();
            $table->string('foto_produk1')->nullable();
            $table->string('foto_produk2')->nullable();
            $table->string('foto_produk3')->nullable();
            $table->string('path')->nullable();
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
        Schema::dropIfExists('peserta_produk_eorder_integrasi');
    }
}
