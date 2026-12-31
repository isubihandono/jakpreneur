<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RefFasilitas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_fasilitas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_kegiatan')->nullable();
            $table->string('tahun')->nullable();
            $table->text('description')->nullable();
            $table->date('jadwal_pendaftaran_mulai')->nullable();
            $table->date('jadwal_pendaftaran_selesai')->nullable();
            $table->date('jadwal_bimbingan_mulai')->nullable();
            $table->date('jadwal_bimbingan_selesai')->nullable();
            $table->integer('jumlah_peserta')->nullable();
            $table->boolean('active')->default(true);
            $table->boolean('is_validated')->nullable();
            $table->string('created_by')->nullable();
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
        Schema::dropIfExists('ref_fasilitas');
    }
}
