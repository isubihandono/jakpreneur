<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaIndikatorPraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_indikator_pra', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('peserta_id')->unsigned()->nullable();  //shortcut untuk baypass peserta_kelompok_sasaran
          $table->foreign('peserta_id')->references('id')->on('peserta_pra_pkt')->onDelete('cascade');
          $table->dateTime('tanggal_input')->nullable();
          $table->double('nilai')->nullable();
          $table->string('jenis_indikator')->nullable();
          $table->integer('created_by')->nullable();
          $table->json('details')->nullable();
          $table->string('updated_by')->nullable();
          $table->dateTime('tgl_validasi')->nullable();
          $table->boolean('is_validated')->nullable();
          $table->string('validated_by')->nullable();
          $table->string('jenis_input')->nullable();
          $table->string('catatan_validasi')->nullable();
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
        Schema::dropIfExists('peserta_indikator_pra');
    }
}
