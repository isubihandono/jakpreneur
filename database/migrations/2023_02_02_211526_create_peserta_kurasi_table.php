<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaKurasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_kurasi', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('peserta_id')->unsigned()->comment('id peserta dari profil_peserta');
          $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
          $table->integer('kurasi_id')->unsigned()->comment('id kurasi dari ref_kurasi');
          $table->foreign('kurasi_id')->references('id')->on('ref_kurasi');
          $table->integer('created_by')->nullable()->comment('id pendamping yg membuat');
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
        Schema::dropIfExists('peserta_kurasi');
    }
}
