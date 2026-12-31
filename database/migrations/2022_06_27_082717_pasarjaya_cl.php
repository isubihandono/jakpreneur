<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class PasarjayaCl extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('pasarjaya_cl', function (Blueprint $table) {
        $table->increments('id');
        $table->string('ktp', 24)->nullable(); //No KTP
        $table->string('nama_anggota', 4000)->nullable();
        $table->string('toko', 4000)->nullable();
        $table->string('kode_material');
        $table->string('material', 4000)->nullable(); //nama barang
        $table->string('bulan')->nullable();
        $table->string('tanggal')->nullable();
        $table->string('tahun')->nullable();
        $table->string('qty')->nullable();
        $table->string('satuan')->nullable();
        $table->string('debit')->nullable();
        $table->string('cash')->nullable();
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
      Schema::dropIfExists('pasarjaya_cl');
    }
}
