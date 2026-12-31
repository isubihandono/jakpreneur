<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPemodalanIntegrasiStatus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_pemodalan_integrasi_status', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pemodalan_id')->unsigned();
            $table->foreign('pemodalan_id')->references('id')->on('peserta_pemodalan_integrasi')->onDelete('cascade');
            $table->string('kode')->nullable();
            $table->string('label')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('status')->nullable();
            $table->integer('id_status')->unsigned()->nullable();
            $table->text('keterangan')->nullable();
            $table->string('step')->nullable();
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
        Schema::dropIfExists('peserta_pemodalan_integrasi_status');
    }
}
