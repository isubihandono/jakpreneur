<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaBantuanUsahasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('peserta_bantuan_usahas', function (Blueprint $table) {
        $table->increments('id');
        $table->integer('bantuan_usaha_id')->unsigned();
        $table->foreign('bantuan_usaha_id')->references('id')->on('ref_bantuan_usaha')->onDelete('cascade');
        $table->string('nik')->nullable();
        $table->string('kk')->nullable();
        $table->string('nama')->nullable();
        $table->string('ponsel')->nullable();
        $table->string('nama_usaha')->nullable();
        $table->string('jenis_usaha')->nullable();
        $table->string('kode_barang')->nullable();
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
        Schema::dropIfExists('peserta_bantuan_usahas');
    }
}
