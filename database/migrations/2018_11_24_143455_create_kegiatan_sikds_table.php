<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKegiatanSikdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_kegiatan_sikd', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pelatihan_id')->unsigned(); //pelatihan
            $table->foreign('pelatihan_id')->references('id')->on('ref_pelatihan')->onDelete('cascade');
            $table->integer('tahun_anggaran'); //tahun anggaran
            $table->string('kode_skpd'); //kode skpd
            $table->string('kode_kegiatan'); //kode kegiatan
            $table->string('nama_kegiatan'); //nama kegiatan
            $table->double('anggaran_murni');
            $table->double('anggaran_perubahan');
            $table->double('total_realisasi');
            $table->timestamps();

            $table->unique(['pelatihan_id','tahun_anggaran','kode_kegiatan'],'idx_p_ta_kk');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ref_kegiatan_sikd');
    }
}
