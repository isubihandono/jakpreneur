<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInkubasiUsahaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('ref_inkubasi_usaha', function (Blueprint $table) {
        $table->increments('id');
        $table->string('nama');
        $table->date('tanggal_mulai');
        $table->date('tanggal_selesai');
        $table->string('penyelenggara')->nullable();
        $table->text('lokasi')->nullable();
        $table->text('keterangan')->nullable();
        $table->boolean('active')->default(true);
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
        Schema::dropIfExists('ref_inkubasi_usaha');
    }
}
