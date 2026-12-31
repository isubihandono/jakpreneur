<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAktifitasTahapansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_aktifitas_tahapan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('tahapan_id')->unsigned();
            $table->foreign('tahapan_id')->references('id')->on('ref_tahapan');
            $table->integer('urutan')->default(0);
            $table->string('nama');    
            $table->text('keterangan')->nullable();    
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
        Schema::dropIfExists('ref_aktifitas_tahapan');
    }
}
