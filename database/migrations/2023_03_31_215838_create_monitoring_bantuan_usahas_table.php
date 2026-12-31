<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMonitoringBantuanUsahasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monitoring_bantuan_usaha', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('bantuan_usaha_id');
          $table->integer('peserta_bantuan_usaha_id');
          $table->string('nama_petugas')->nullable();
          $table->string('ponsel_petugas')->nullable();
          $table->string('unit_kerja')->nullable();
          $table->string('gelombang_monitoring')->nullable();
          $table->date('tanggal_kunjungan');
          $table->string('kode_barang')->nullable();
          $table->string('jumlah')->nullable();
          $table->string('created_by')->nullable();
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
        Schema::dropIfExists('monitoring_bantuan_usaha');
    }
}
