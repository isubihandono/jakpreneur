<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSertifikasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_sertifikasi', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('fasilitas_id')->unsigned();
            $table->foreign('fasilitas_id')->references('id')->on('ref_fasilitas')->onDelete('cascade');
            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('tahun')->nullable();
            $table->string('omset', 255)->nullable();
            $table->integer('profil_usaha_id')->nullable();
            $table->integer('status_pengajuan');
            $table->integer('verifikasi');
            $table->string('catatan', 255)->nullable();
            $table->integer('pendamping_id')->nullable()->comment('id pendamping dinas dari profil_kasatpel yang is_tugas = 2');
            $table->integer('angkatan_id')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('absen');
            $table->integer('absen2');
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
        Schema::dropIfExists('ref_sertifikasi');
    }
}
