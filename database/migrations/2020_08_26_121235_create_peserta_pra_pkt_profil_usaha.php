<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPraPktProfilUsaha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_pra_pkt_profil_usaha', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('peserta_id')->unsigned();
          $table->foreign('peserta_id')->references('id')->on('peserta_pra_pkt')->onDelete('cascade');
          $table->string('nama_usaha');
          $table->string('jenis_usaha');
          $table->string('email');
          $table->string('ponsel', 32)->nullable();
          $table->string('komoditi_usaha')->nullable();
          $table->string('provinsi_id')->nullable();
          $table->string('kabupaten_id')->nullable();
          $table->string('kecamatan_id')->nullable();
          $table->string('kelurahan_id')->nullable();
          $table->integer('no_rt')->nullable();
          $table->integer('no_rw')->nullable();
          $table->string('alamat_usaha')->nullable();
          $table->boolean('alamat_rumah')->default(false)->comment('1 = Sama dengan alamat rumah, 0 = Berbeda dengan alamat rumah');
          $table->date('mulai_beroperasi')->nullable();
          $table->string('geotagging')->nullable();
          $table->string('bantuan_id')->nullable();
          $table->string('bantuan_desc')->nullable();
          $table->string('created_by')->nullable();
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
        Schema::dropIfExists('peserta_pra_pkt_profil_usaha');
    }
}
