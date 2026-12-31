<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPemodalanIntegrasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_pemodalan_integrasi', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('peserta_id')->unsigned()->nullable();
          $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
          $table->string('nomor_pengajuan');
          $table->dateTime('tanggal_pengajuan');
          $table->double('nominal_pengajuan');
          $table->integer('tenor_pengajuan');
          $table->integer('peserta_perizinan_id');
          $table->integer('investor_id');
          $table->double('nominal_approval');
          $table->integer('tenor_approval');
          $table->integer('status_pemodalan');
          $table->dateTime('tanggal_pencairan');
          $table->string('jenis_pemodalan');
          $table->string('remarks');
          $table->string('created_by')->nullable();
          $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('peserta_pemodalan_integrasi');
    }
}
