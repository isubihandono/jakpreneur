<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKasatpelPenggantisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kasatpel_pengganti', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('kasatpel_awal')->unsigned(); //kasatpel utama
            $table->foreign('kasatpel_awal')->references('id')->on('profil_kasatpel');
            $table->integer('kasatpel_baru')->unsigned(); //kasatpel pengganti
            $table->foreign('kasatpel_baru')->references('id')->on('profil_kasatpel');
            $table->datetime('sampai')->nullable(); //diisi jika pengganti sementara
            $table->integer('diubah_oleh')->unsigned(); //user id kasatpel yang melakukan penggantian tersebut
            $table->foreign('diubah_oleh')->references('id')->on('users');
            $table->text('keterangan')->nullable();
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
        Schema::dropIfExists('kasatpel_pengganti');
    }
}
