<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePendampingPenggantisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pendamping_pengganti', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pendamping_awal')->unsigned(); //pendamping utama
            $table->foreign('pendamping_awal')->references('id')->on('profil_pendamping');
            $table->integer('pendamping_baru')->unsigned(); //pendamping pengganti
            $table->foreign('pendamping_baru')->references('id')->on('profil_pendamping');
            $table->datetime('sampai')->nullable(); //diisi jika pengganti sementara
            $table->integer('diubah_oleh')->unsigned(); //user id kasatpel yang melakukan penggantian tersebut
            $table->foreign('diubah_oleh')->references('id')->on('users');
            $table->text('keterangan')->nullabel();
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
        Schema::dropIfExists('pendamping_pengganti');
    }
}
