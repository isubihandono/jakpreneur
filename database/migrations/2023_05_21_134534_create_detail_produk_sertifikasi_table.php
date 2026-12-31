<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetailProdukSertifikasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detail_produk_sertifikasi', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_sertifikasi')->unsigned()->nullable();
            $table->foreign('id_sertifikasi')->references('id')->on('ref_sertifikasi')->onDelete('cascade');
            $table->integer('id_produk');
            $table->string('nama_produk');
            $table->string('filename');
            $table->integer('verifikasi');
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
        Schema::dropIfExists('detail_produk_sertifikasi');
    }
}
