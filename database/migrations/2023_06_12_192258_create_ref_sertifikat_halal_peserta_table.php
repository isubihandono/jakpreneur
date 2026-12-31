<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSertifikatHalalPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_sertifikat_halal_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_sertifikasi')->nullable();
            $table->string('nomor_sttd');
            $table->string('nama_peserta');
            $table->string('nik');
            $table->string('nama_fasilitas');
            $table->string('auditor');
            $table->date('tanggal_audit')->nullable();
            $table->date('tanggal_sidang_fatwa')->nullable();
            $table->date('tanggal_ketetapan_halal')->nullable();
            $table->string('nomor_ketetapan_surat');
            $table->date('tanggal_terbit')->nullable();
            $table->string('nomor_sertifikat_halal');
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
        Schema::dropIfExists('ref_sertifikat_halal_peserta');
    }
}
