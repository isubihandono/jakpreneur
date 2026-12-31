<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRekrutmenPendaftarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rekrutmen_pendaftar', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('nik');
            $table->integer('rekrutmen_tahapan_id')->unsigned();
            $table->foreign('rekrutmen_tahapan_id')->references('id')->on('rekrutmen_tahapan');
            $table->boolean('lulus')->nullable(); //null: belum dinilai
            $table->text('catatan')->nullable();  //catatan penilaian
            $table->integer('penilai_id')->unsigned()->nullable();  //user yang melakukan penilaian
            $table->foreign('penilai_id')->references('id')->on('users');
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
        Schema::dropIfExists('rekrutmen_pendaftar');
    }
}
