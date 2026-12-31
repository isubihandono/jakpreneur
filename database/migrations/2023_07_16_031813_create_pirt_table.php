<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePirtTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pirt', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nik',240)->nullable(); 
            $table->string('kk',240)->nullable(); 
            $table->string('nama_pemilik',200)->nullable(); 
            $table->string('kabupaten_ktp',100)->nullable();
            $table->string('kecamatan_ktp',100)->nullable();
            $table->string('kelurahan_ktp',100)->nullable();
            $table->string('alamat_ktp',255)->nullable();
            $table->string('ponsel',200)->nullable();
            $table->string('email',100)->nullable();
            $table->string('nama_usaha',100)->nullable();
            $table->string('dinas_pengampu',255)->nullable();
            $table->string('kabupaten_usaha',255)->nullable();
            $table->string('kecamatan_usaha',100)->nullable();
            $table->string('kelurahan_usaha',100)->nullable();
            $table->string('alamat_usaha','255')->nullable();
            $table->string('komoditi',100)->nullable();
            $table->string('jenis_produk',255)->nullable();
            $table->string('nib',200)->nullable();
            $table->string('no_pirt',100)->nullable();
            $table->string('id_skpd',100)->nullable();
            $table->string('kode_skpd',100)->nullable();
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
        Schema::dropIfExists('pirt');
    }
}
