<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKelompokSasaranTahapansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_kelompok_sasaran_tahapan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('kelompok_sasaran_id')->unsigned();
            $table->foreign('kelompok_sasaran_id')->references('id')->on('ref_kelompok_sasaran')->onDelete('cascade');
            $table->integer('tahapan_id')->unsigned();
            $table->foreign('tahapan_id')->references('id')->on('ref_tahapan')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['kelompok_sasaran_id','tahapan_id'],'idx_kst');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ref_kelompok_sasaran_tahapan');
    }
}
