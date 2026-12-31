<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_pelatihan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('jenis_pelatihan_id')->unsigned(); //jenis pelatihan
            $table->foreign('jenis_pelatihan_id')->references('id')->on('ref_jenis_pelatihan');
            $table->integer('pelatihan_dokumen_id')->unsigned(); //jenis pelatihan dokumen ceklis
            $table->foreign('pelatihan_dokumen_id')->references('id')->on('ref_pelatihan_dokumen');
            $table->string('nama');
            $table->string('lokasi'); //lokasi dilakukan pelatihan
            $table->text('keterangan')->nullable();
            $table->boolean('active')->default(true);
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
        Schema::dropIfExists('ref_pelatihan');
    }
}
