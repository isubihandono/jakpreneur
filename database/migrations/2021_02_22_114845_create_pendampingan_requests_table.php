<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePendampinganRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pendampingan_requests', function (Blueprint $table) {
            $table->increments('id');
            $table->increments('peserta_id');
            $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
            $table->increments('pendampingan_jenis_id');
            $table->foreign('pendampingan_jenis_id')->references('id')->on('pendampingan_jenis');
            $table->string('jenis_lainnya')->nullable();
            $table->string('deskripsi',4000); //oracle max varchar2 size 4000
            $table->string('status')->default('menunggu');  //menunggu, sudah (sudah ditindak lanjuti), selesai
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
        Schema::dropIfExists('pendampingan_requests');
    }
}
