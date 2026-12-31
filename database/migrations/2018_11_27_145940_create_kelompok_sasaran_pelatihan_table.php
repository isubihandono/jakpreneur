<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKelompokSasaranPelatihanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_kelompok_sasaran_pelatihan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pelatihan_id')->unsigned(); //pelatihan
            $table->foreign('pelatihan_id')->references('id')->on('ref_pelatihan')->onDelete('cascade');      
            $table->integer('kelompok_sasaran_id')->unsigned();
            $table->foreign('kelompok_sasaran_id')->references('id')->on('ref_kelompok_sasaran')->onDelete('cascade');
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
        Schema::dropIfExists('ref_kelompok_sasaran_pelatihan');
    }
}
