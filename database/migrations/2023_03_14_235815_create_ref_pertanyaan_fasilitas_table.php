<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefPertanyaanFasilitasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('ref_pertanyaan_fasilitas', function (Blueprint $table) {
        $table->increments('id');
        $table->integer('kategori')->unsigned();
        $table->foreign('kategori')->references('id')->on('ref_general')->onDelete('cascade');
        $table->string('tahun')->nullable();
        $table->string('pertanyaan')->nullable();
        $table->string('jenis_jawaban')->nullable();
        $table->string('pilihan')->nullable();
        $table->boolean('is_catatan')->default(false);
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
        Schema::dropIfExists('ref_pertanyaan_fasilitas');
    }
}