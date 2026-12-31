<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBantuanUsahasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_bantuan_usaha', function (Blueprint $table) {
            $table->increments('id');
            $table->string('kode_bantuan_usaha')->nullable();
            $table->integer('jenis_barang')->unsigned();
            // ---- Changed SOP 04/05/2023
            // $table->foreign('jenis_barang')->references('id')->on('ref_general')->onDelete('cascade');
            $table->string('nama_barang', 500)->nullable();
            $table->integer('jumlah')->nullable();
            $table->string('tahun')->nullable();
            $table->integer('nama_penyelenggara')->unsigned();
            $table->integer('nama_pelatihan')->unsigned();
            $table->foreign('nama_pelatihan')->references('id')->on('ref_pelatihan')->onDelete('cascade');
            $table->date('tanggal_pemberian')->nullable();
            $table->string('created_by')->nullable();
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
        Schema::dropIfExists('ref_bantuan_usaha');
    }
}
