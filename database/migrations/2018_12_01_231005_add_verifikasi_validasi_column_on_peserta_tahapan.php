<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVerifikasiValidasiColumnOnPesertaTahapan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('peserta_tahapan', function (Blueprint $table) {
          $table->boolean('selesai')->default(false); //mark as done by peserta sehingga bisa diverifikasi(status->verifikasi)
          $table->string('status_verifikasi')->default('belum');  //belum: belum diverifikasi, (verifikasi_diterima, verifikasi_ditolak):status->terverifikasi
          $table->datetime('tgl_verifikasi')->nullable();
          $table->text('catatan_verifikasi')->nullable();
          $table->integer('verified_by')->unsigned()->nullable(); //user pendamping yang melakukan verifikasi
          $table->foreign('verified_by')->references('id')->on('users');
          $table->string('status_validasi')->default('belum');  //belum: belum divalidasi, (validasi_diterima, validasi_ditolak):status->tervalidasi
          $table->datetime('tgl_validasi')->nullable();
          $table->text('catatan_validasi')->nullable();
          $table->integer('validated_by')->unsigned()->nullable(); //user kasatpel yang melakukan validasi
          $table->foreign('validated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('peserta_tahapan', function (Blueprint $table) {
            //
        });
    }
}
