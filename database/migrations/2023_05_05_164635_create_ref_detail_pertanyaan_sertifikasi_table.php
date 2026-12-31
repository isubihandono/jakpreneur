<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefDetailPertanyaanSertifikasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_detail_pertanyaan_sertifikasi', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_sertifikasi')->unsigned();
            $table->foreign('id_sertifikasi')->references('id')->on('ref_sertifikasi')->onDelete('cascade');
            $table->integer('id_pertanyaan')->unsigned();
            $table->foreign('id_pertanyaan')->references('id')->on('ref_pertanyaan_fasilitas')->onDelete('cascade');
            $table->string('answer')->nullable();
            $table->string('verifikasi')->nullable();
            $table->string('catatan', 255)->nullable();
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
        Schema::dropIfExists('ref_detail_pertanyaan_sertifikasi');
    }
}
