<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaValidasiTahapansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_validasi_tahapan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_tahapan_id')->unsigned();
            $table->foreign('peserta_tahapan_id')->references('id')->on('peserta_tahapan')->onDelete('cascade');
            $table->datetime('tgl_validasi');
            $table->string('status')->default('menunggu');  //menunggu, dalam proses, sesuai, perbaiki
            $table->text('catatan')->nullable();
            $table->integer('validated_by')->unsigned(); //user kasatpel yang melakukan validasi
            $table->foreign('validated_by')->references('id')->on('users');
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
        Schema::dropIfExists('peserta_validasi_tahapan');
    }
}
