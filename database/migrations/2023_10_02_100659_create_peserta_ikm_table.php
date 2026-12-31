<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaIkmTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_ikm', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nik')->nullable();
            $table->integer('id_sertifikasi')->unsigned()->nullable();
            $table->foreign('id_sertifikasi')->references('id')->on('ref_sertifikasi')->onDelete('cascade');
            $table->date('tanggal_pertemuan')->nullable();
            $table->integer('status')->nullable();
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
        Schema::dropIfExists('peserta_ikm');
    }
}
