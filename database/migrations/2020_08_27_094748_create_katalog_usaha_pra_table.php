<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKatalogUsahaPraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('katalog_usaha_pra', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('profil_usaha_id')->nullable();
          $table->string('nama_produk');
          $table->text('keterangan')->nullable();
          $table->string('alamat')->nullable();
          $table->string('telp')->nullable();
          $table->double('harga_min')->nullable();
          $table->double('harga_max')->nullable();
          $table->integer('peserta_id')->unsigned();
          $table->foreign('peserta_id')->references('id')->on('peserta_pra_pkt')->onDelete('cascade');
          $table->boolean('active')->default(true);
          $table->string('website')->nullable();
          $table->integer('peserta_kelompok_sasaran_id')->unsigned();
          $table->foreign('peserta_kelompok_sasaran_id')->references('id')->on('peserta_kelompok_sasaran');
          $table->boolean('published')->default(false); //true maka tampil di frontpage. field ini diset oleh pendamping
          $table->char('provinsi_id', 2)->nullable();
          $table->char('kabupaten_id', 4)->nullable();
          $table->char('kecamatan_id', 7)->nullable();
          $table->char('kelurahan_id', 10)->nullable();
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
        Schema::dropIfExists('katalog_usaha_pra');
    }
}
