<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPraPktTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_pra_pkt', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama');
            $table->string('nik');
            $table->string('no_kk');
            $table->string('email')->nullable();
            $table->string('ponsel')->nullable();
            $table->string('alamat_ktp')->nullable();
            $table->string('alamat_domisili')->nullable();
            $table->string('alamat_usaha')->nullable();
            $table->string('jenis_kelamin')->nullable();  //L: Laki-laki, P: Perempuan
            $table->integer('jenis_usaha_id')->unsigned()->nullable();
            $table->foreign('jenis_usaha_id')->references('id')->on('ref_jenis_usaha');
            $table->integer('kelompok_sasaran_id')->unsigned()->nullable();
            $table->foreign('kelompok_sasaran_id')->references('id')->on('ref_kelompok_sasaran');
            $table->integer('urutan_tahapan')->nullable();
            $table->foreign('urutan_tahapan')->references('urutan')->on('ref_tahapan');
            $table->string('wilayah')->nullable();
            $table->string('kode_skpd')->nullable();
            $table->foreign('kode_skpd')->references('kode')->on('ref_skpd');
            $table->integer('no_prop')->nullable();
            $table->integer('no_kab')->nullable();
            $table->integer('no_kec')->nullable();
            $table->integer('no_kel')->nullable();
            $table->integer('no_rw')->nullable();
            $table->integer('no_rt')->nullable();
            $table->string('nama_kel')->nullable();
            $table->string('nama_kec')->nullable();
            $table->string('nama_kab')->nullable();
            $table->integer('jwsnm')->nullable();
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
        Schema::dropIfExists('peserta_pra_pkt');
    }
}
