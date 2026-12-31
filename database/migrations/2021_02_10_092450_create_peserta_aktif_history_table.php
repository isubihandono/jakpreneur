<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaAktifHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_aktif_history', function (Blueprint $table) {
            $table->increments('id');
            $table->increments('peserta_id');
            $table->increments('kategori_id')->nullable();
            $table->boolean('status_aktif');
            $table->string('status_desc')->nullable();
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
        Schema::dropIfExists('peserta_aktif_history');
    }
}
