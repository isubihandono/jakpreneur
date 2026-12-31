<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProdukUsahaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produk_usaha', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('profil_usaha_id')->unsigned()->nullable();
            $table->foreign('profil_usaha_id')->references('id')->on('users_profil_usaha')->onDelete('cascade');
            $table->string('nama_produk');
            $table->double('harga_asli', 16, 0);
            $table->double('harga_diskon', 16, 0)->default(0)->nullable();
            $table->integer('diskon_persen')->default(0)->nullable();
            $table->boolean('diskon_is_manual');
            $table->text('deskripsi')->nullable();
            $table->boolean('status')->default(0);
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
        Schema::dropIfExists('produk_usaha');
    }
}
