<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLinkPemasaranUsaha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('link_pemasaran_usaha', function (Blueprint $table) {
          $table->increments('id');
          $table->string('jenis');
          $table->string('nama')->nullable();
          $table->string('url')->nullable();
          $table->integer('profil_usaha_id')->unsigned();
          $table->foreign('profil_usaha_id')->references('id')->on('peserta_profil_usaha')->onDelete('cascade');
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
        Schema::dropIfExists('link_pemasaran_usaha');
    }
}
