<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePendampingPesertasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pendamping_peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_id')->unsigned(); //peserta
            $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
            $table->integer('pendamping_id')->unsigned(); //pendamping
            $table->foreign('pendamping_id')->references('id')->on('profil_pendamping');
            $table->integer('pendamping_pengganti_id')->unsigned()->nullable(); //pendamping pengganti, jika isi berarti pendamping_id adalah pendamping pengganti sementara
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
        Schema::dropIfExists('pendamping_peserta');
    }
}
