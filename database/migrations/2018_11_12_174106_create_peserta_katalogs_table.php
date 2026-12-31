<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaKatalogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //media collection gambar produk
        //tag produk
        Schema::create('katalog_usaha', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_produk');
            $table->text('keterangan')->nullable();
            $table->string('alamat')->nullable();
            $table->string('telp')->nullable();
            $table->double('harga_min')->nullable();
            $table->double('harga_max')->nullable();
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
        Schema::dropIfExists('katalog_usaha');
    }
}
