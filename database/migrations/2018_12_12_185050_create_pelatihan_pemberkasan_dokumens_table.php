<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanPemberkasanDokumensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pelatihan_pemberkasan_dokumen', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pelatihan_pemberkasan_id')->unsigned();
            $table->foreign('pelatihan_pemberkasan_id')->references('id')->on('pelatihan_pemberkasan')->onDelete('cascade');
            $table->integer('peserta_dokumen_id')->unsigned();
            $table->foreign('peserta_dokumen_id')->references('id')->on('peserta_dokumen');              
            $table->timestamps();

            $table->unique(['pelatihan_pemberkasan_id','peserta_dokumen_id'],'idx_ppi_pdi');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pelatihan_pemberkasan_dokumen');
    }
}
