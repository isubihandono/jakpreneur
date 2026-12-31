<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFotoProdukUsahasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('foto_produk_usaha', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('produk_usaha_id')->unsigned()->nullable();
            $table->foreign('produk_usaha_id')->references('id')->on('produk_usaha')->onDelete('cascade');
            $table->string('filename')->nullable();
            $table->boolean('verifikasi')->default(0);
            $table->string('verif_by')->nullable();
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
        Schema::dropIfExists('foto_produk_usahas');
    }
}
