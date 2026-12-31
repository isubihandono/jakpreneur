<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaProfilUsaha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_profil_usaha', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('peserta_id')->unsigned();
          $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
          $table->string('nama_usaha');
          $table->string('jenis_usaha');
          $table->string('email');
          $table->string('ponsel', 32)->nullable();
          $table->string('komoditi_usaha')->nullable();
          $table->string('provinsi_id');
          $table->string('kabupaten_id');
          $table->string('kecamatan_id');
          $table->string('kelurahan_id');
          $table->integer('no_rt')->nullable();
          $table->integer('no_rw')->nullable();
          $table->string('alamat_usaha')->nullable();
          $table->date('mulai_beroperasi')->nullable();
          $table->string('geotagging')->nullable();
          $table->integer('bantuan_id')->nullable();
          $table->string('bantuan_desc')->nullable();
          $table->string('created_by');
          $table->boolean('active')->default(true);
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
        Schema::dropIfExists('peserta_profil_usaha');
    }
}
