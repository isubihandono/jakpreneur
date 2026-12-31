<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldTambahanOnAcara extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('acara', function (Blueprint $table) {
        $table->char('nama_penyelenggara');
        $table->text('deskripsi_acara')->nullable();
        $table->dateTime('jadwal_pelaksanaan_mulai')->nullable();
        $table->dateTime('jadwal_pelaksanaan_selesai')->nullable();
        $table->string('lokasi')->nullable();
        $table->string('penanggung_jawab')->nullable();
        $table->string('no_hp_penanggung_jawab')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('acara', function (Blueprint $table) {
      });
    }
}
