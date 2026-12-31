<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogPerizinanSchedulersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_perizinan_schedulers', function (Blueprint $table) {
            $table->string('ip_address');
            $table->integer('peserta_id');
            $table->integer('peserta_kelompok_sasaran_id');
            $table->integer('jenis_perizinan_id');
            $table->string('nama_usaha')->nullable();
            $table->text('alamat_usaha')->nullable();
            $table->string('nomor')->nullable();
            $table->string('keterangan')->nullable();
            $table->string('tanggal_sk')->nullable();
            $table->string('masa_berlaku')->nullable();
            $table->string('lat')->nullable();
            $table->string('long')->nullable();
            $table->string('no_permohonan')->nullable();
            $table->string('status')->nullable();
            $table->text('details')->nullable();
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
        Schema::dropIfExists('log_perizinan_schedulers');
    }
}
