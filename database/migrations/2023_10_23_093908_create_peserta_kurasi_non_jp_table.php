<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaKurasiNonJpTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_kurasi_non_jp', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nik',24)->unique();
            $table->string('kk',24);
            $table->string('nama')->nullable();
            $table->string('ponsel')->nullable();
            $table->string('instagram')->nullable();
            $table->string('jenis_kelamin',16)->nullable();
            $table->string('alamat')->nullable();
            $table->string('kelurahan',50)->nullable();
            $table->string('kecamatan',50)->nullable();
            $table->string('kabupaten',50)->nullable();
            $table->string('provinsi',50)->nullable();
            $table->string('jenis_usaha', 255)->nullable();
            $table->string('nama_komersil', 255)->nullable();
            $table->string('nama_lengkap_perusahaan', 255)->nullable();
            $table->string('nib', 30)->nullable();
            $table->string('modal_usaha', 50)->nullable();
            $table->string('alamat_usaha', 255)->nullable();
            $table->string('kabupaten_usaha', 255)->nullable();
            $table->string('kecamatan_usaha', 255)->nullable();
            $table->string('kelurahan_usaha', 255)->nullable();
            $table->string('nama_produk');
            $table->text('deskripsi_produk')->nullable();
            $table->double('harga_produk', 16, 0);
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
        Schema::dropIfExists('peserta_kurasi_non_jp');
    }
}
