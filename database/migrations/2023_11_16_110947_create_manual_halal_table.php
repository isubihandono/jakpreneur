<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateManualHalalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manual_halal', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nik',24)->nullable();
            $table->string('kk',24)->nullable();
            $table->string('nama_pemilik_usaha',50)->nullable();  //sync with user->email
            $table->string('wilayah',50)->nullable(); //sync with user->ponsel
            $table->string('kecamatan',50)->nullable(); //sync with user->name
            $table->string('kelurahan',50)->nullable(); //sync with user->alamat
            $table->string('alamat_ktp',150)->nullable();
            $table->string('whatsApp',50)->nullable();
            $table->string('email',50)->nullable();
            $table->string('nama_usaha',50)->nullable();
            $table->string('status_kawin',50)->nullable();
            $table->string('status_keluarga',50)->nullable();
            $table->string('pendidikan',50)->nullable();
            $table->string('pekerjaan',50)->nullable();
            $table->string('dinas_Pengampu',50)->default('wni');  //wni,wna
            $table->string('wilayah_usaha',50)->nullable();
            $table->string('kecamatan_usaha',50)->nullable();
            $table->string('kelurahan_usaha',50)->nullable();
            $table->string('alamat_usaha',50)->nullable();
            $table->string('komoditi_usaha',50)->nullable();
            $table->string('jenis_produk',50)->nullable();
          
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
        Schema::dropIfExists('manual_halal');
    }
}
