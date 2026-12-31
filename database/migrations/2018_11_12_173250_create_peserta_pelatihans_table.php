<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPelatihansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_pelatihan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_id')->unsigned(); //pelatihan
            $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
            $table->integer('pelatihan_id')->unsigned(); //pelatihan
            $table->foreign('pelatihan_id')->references('id')->on('ref_pelatihan');
            $table->integer('pelatihan_angkatan_id')->unsigned()->nullable(); //pelatihan angkatan
            $table->foreign('pelatihan_angkatan_id')->references('id')->on('ref_pelatihan_angkatan');
            $table->string('penilaian')->nullable();  //hasil pelatihan dimasukkan saat verifikasi dan bisa diubah saat validasi: gagal:tidak mengikuti pelatihan, kurang, cukup, baik, baik sekali
            $table->string('status')->default('menunggu');  //status pelatihan: menunggu: menunggu pemberkasan, accepted: pendaftaran diterima, rejected: pendaftaran ditolak, verifikasi/terverifikasi, validasi/tervalidasi
            $table->datetime('tgl_verifikasi')->nullable();
            $table->integer('verified_by')->unsigned()->nullable(); //user id pendamping yg melakukan verifikasi
            $table->foreign('verified_by')->references('id')->on('users');
            $table->text('catatan_verifikasi')->nullable();
            $table->datetime('tgl_validasi')->nullable();
            $table->integer('validated_by')->unsigned()->nullable(); //user id kasatpel yg melakukan validasi
            $table->foreign('validated_by')->references('id')->on('users');
            $table->text('catatan_validasi')->nullable();
            $table->timestamps();

            $table->unique(['peserta_id','pelatihan_angkatan_id'],'idx_s_pa');
            $table->unique(['peserta_id','pelatihan_id'],'idx_pi_pi');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('peserta_pelatihan');
    }
}
