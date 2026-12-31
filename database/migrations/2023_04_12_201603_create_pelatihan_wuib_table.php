<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanWUIBTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_pelatihan_wuib', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_pelatihan')->nullable();
            $table->integer('jenis_usaha')->unsigned();
            $table->foreign('jenis_usaha')->references('id')->on('ref_jenis_usaha')->onDelete('cascade');
            $table->string('jenis_barang')->nullable();
            $table->integer('nama_barang')->unsigned();
            $table->foreign('nama_barang')->references('id')->on('ref_bantuan_usaha')->onDelete('cascade');
            $table->date('tanggal_mulai_pendaftaran');
            $table->date('tanggal_selesai_pendaftaran');
            $table->integer('penanggung_jawab')->unsigned();
            $table->foreign('penanggung_jawab')->references('id')->on('profil_pendamping')->onDelete('cascade');
            $table->string('ponsel_pj')->nullable();
            $table->string('kuota_peserta')->nullable();
            $table->string('created_by')->nullable();
            $table->string('kecamatan')->nullable();
            $table->integer('nama_penyelenggara')->nullable();
            $table->integer('active')->nullable();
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
        Schema::dropIfExists('ref_pelatihan_wuib');
    }
}
