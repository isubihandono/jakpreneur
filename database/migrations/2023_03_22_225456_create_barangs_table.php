<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBarangsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_barang', function (Blueprint $table) {
          $table->increments('id');
          $table->string('kode_barang')->nullable();
          $table->string('nama_barang')->nullable();
          $table->integer('bantuan_usaha_id')->unsigned();
          $table->foreign('bantuan_usaha_id')->references('id')->on('ref_bantuan_usaha')->onDelete('cascade');
          $table->integer('pelatihan_wuib_id')->unsigned();
          $table->foreign('pelatihan_wuib_id')->references('id')->on('ref_pelatihan_wuib')->onDelete('cascade');
          $table->integer('received_by')->nullable();
          $table->foreign('received_by')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('ref_barang');
    }
}