<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanWuibAngkatansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_pelatihan_wuib_angkatan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pelatihan_wuib_id')->unsigned();
            $table->foreign('pelatihan_wuib_id')->references('id')->on('ref_pelatihan_wuib')->onDelete('cascade');
            $table->string('nama')->nullable();
            $table->date('tanggal_mulai_pemberkasan');
            $table->date('tanggal_selesai_pemberkasan');
            $table->date('tanggal_mulai_pelatihan');
            $table->date('tanggal_selesai_pelatihan');
            $table->string('lokasi_pemberkasan')->nullable();
            $table->string('lokasi_pelatihan')->nullable();
            $table->string('kuota')->nullable();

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
        Schema::dropIfExists('pelatihan_wuib_angkatan');
    }
}