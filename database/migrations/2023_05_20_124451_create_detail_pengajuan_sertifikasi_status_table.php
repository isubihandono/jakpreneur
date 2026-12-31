<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetailPengajuanSertifikasiStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detail_pengajuan_sertifikasi_status', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sertifikasi_id')->unsigned();
            $table->foreign('sertifikasi_id')->references('id')->on('ref_sertifikasi')->onDelete('cascade');
            $table->string('nomor_surat')->nullable();
            $table->string('kode')->nullable();
            $table->string('label')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('status')->nullable();
            $table->integer('id_status')->unsigned()->nullable();
            $table->text('catatan')->nullable();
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
        Schema::dropIfExists('detail_pengajuan_sertifikasi_status');
    }
}
