<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSertifikasiAngkatanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_sertifikasi_angkatan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('fasilitas_id')->unsigned();
            $table->foreign('fasilitas_id')->references('id')->on('ref_fasilitas')->onDelete('cascade');
            $table->string('nama')->nullable();
            $table->date('tanggal_mulai_pemberkasan');
            $table->date('tanggal_selesai_pemberkasan');
            $table->date('tanggal_bimbingan_mulai');
            $table->date('tanggal_bimbingan_selesai');
            $table->string('lokasi_pemberkasan')->nullable();
            $table->string('lokasi_pelatihan')->nullable();
            $table->string('kuota')->nullable();
            $table->string('sisa_kuota')->nullable();
            $table->integer('pendamping_id')->nullable()->comment('id pendamping dinas dari profil_kasatpel yang is_tugas = 2');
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
        Schema::dropIfExists('ref_sertifikasi_angkatan');
    }
}
