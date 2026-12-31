<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProdukSertifikatHalalPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produk_sertifikat_halal_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_sertifikat_halal')->unsigned()->nullable();
            $table->foreign('id_sertifikat_halal')->references('id')->on('ref_sertifikat_halal_peserta')->onDelete('cascade');
            $table->integer('id_sertifikasi')->unsigned()->nullable();
            $table->foreign('id_sertifikasi')->references('id')->on('ref_sertifikasi')->onDelete('cascade');
            $table->integer('id_produk');
            $table->string('nama_produk');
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
        Schema::dropIfExists('produk_sertifikat_halal_peserta');
    }
}
