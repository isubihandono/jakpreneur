<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanKolaboratorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_pelatihan_kolaborator', function (Blueprint $table) {
            $table->increments('id');
            $table->string('penyelenggara');
            $table->string('nama_pelatihan');
            $table->dateTime('tanggal_pelatihan');
            $table->text('lokasi_pelatihan');
            $table->text('keterangan_pelatihan');
            $table->integer('jumlah_kuota');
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
        Schema::dropIfExists('_ref_pelatihan_kolaborator');
    }
}
