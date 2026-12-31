<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogPengajuanPindahSkpdTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_pengajuan_pindah_skpd', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('peserta_id')->nullable();
            $table->string('nama_peserta')->nullable();
            $table->string('nik')->nullable();
            $table->text('alamat_usaha')->nullable();
            $table->bigInteger('jenis_usaha')->nullable();
            $table->bigInteger('skpd_baru')->nullable();
            $table->bigInteger('skpd_lama')->nullable();
            $table->text('alasan')->nullable();
            $table->text('status_pindah')->nullable();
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
        Schema::dropIfExists('log_pengajuan_pindah_skpd');
    }
}
