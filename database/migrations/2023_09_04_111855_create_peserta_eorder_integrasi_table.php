<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaEorderIntegrasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_eorder_integrasi', function (Blueprint $table) {
            $table->increments('id');
            $table->date('tanggal_daftar')->nullable();
            $table->string('jenis_binaan')->nullable();
            $table->string('nama_pemilik')->nullable();
            $table->string('nik')->nullable();
            $table->string('ponsel')->nullable();
            $table->string('email')->nullable();
            $table->string('logo_usaha')->nullable();
            $table->string('kategori_usaha')->nullable();
            $table->string('pkp_nonpkp')->nullable();
            $table->string('sk_umkm')->nullable();
            $table->string('jenis_usaha')->nullable();
            $table->string('npwp')->nullable();
            $table->string('izin_usaha')->nullable();
            $table->string('bank')->nullable();
            $table->string('nomor_rekening')->nullable();
            $table->string('spt_tahunan')->nullable();
            $table->string('alamat')->nullable();
            $table->string('negara')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kotamadya')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('longtitude')->nullable();
            $table->string('langtitude')->nullable();
            $table->string('kategori_pajak')->nullable();
            $table->string('skpd_id')->nullable();
            $table->string('kasatpel_id')->nullable();
            $table->string('pendamping_id')->nullable();
            $table->string('path')->nullable();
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
        Schema::dropIfExists('peserta_eorder_integrasi');
    }
}
