<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanDigitalPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pelatihan_digital_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_pelatihan');
            $table->integer('pelatihan_id');
            $table->integer('peserta_id');
            $table->string('nik');
            $table->integer('jumlah_daftar')->default(1);
            $table->integer('status')->default(1);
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
        Schema::dropIfExists('pelatihan_digital_peserta');
    }
}
