<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRekrutmenSeleksiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rekrutmen_seleksi', function (Blueprint $table) {
            $table->increments('id');
            $table->string('kode_skpd');  //skpd yang melakukan rekrutmen
            $table->foreign('kode_skpd')->references('kode')->on('ref_skpd');
            $table->string('nama');
            $table->text('isi')->nullable();
            $table->text('keterangan')->nullable();
            $table->datetime('tgl_published')->nullable();  //wajib diisi saat request published
            $table->datetime('tgl_unpublished')->nullable(); //wajib diisi saat request published
            $table->boolean('published')->nullable()->default(false); //jika null berarti minta untuk dipublish
            $table->integer('publisher_id')->unsigned()->nullable();  //user yang mempublish info rekrutmen ke umum
            $table->foreign('publisher_id')->references('id')->on('users');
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
        Schema::dropIfExists('rekrutmen_seleksi');
    }
}
