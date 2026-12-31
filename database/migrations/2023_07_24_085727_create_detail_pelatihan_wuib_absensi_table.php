<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetailPelatihanWuibAbsensiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detail_pelatihan_wuib_absensi', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_peserta_wuib');
            $table->integer('id_pelatihan_wuib');
            $table->integer('id_pertemuan_wuib')->unsigned();
            $table->foreign('id_pertemuan_wuib')->references('id')->on('pelatihan_wuib_absensis')->onDelete('cascade');
            $table->date('tanggal_absensi');
            $table->string('pertemuan')->nullable();
            $table->integer('status');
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
        Schema::dropIfExists('detail_pelatihan_wuib_absensi');
    }
}
