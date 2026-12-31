<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefKriteriaKurasiDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_kriteria_kurasi_detail', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('kriteria_id')->unsigned()->comment('id kriteria dari ref_kriteria_kurasi');
            $table->foreign('kriteria_id')->references('id')->on('ref_kriteria_kurasi')->onDelete('cascade');
            $table->string('nama');
            $table->text('deskripsi')->nullable();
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
        Schema::dropIfExists('ref_kriteria_kurasi_detail');
    }
}
