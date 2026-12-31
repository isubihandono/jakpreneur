<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RefKpiPertanyaanDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_kpi_pertanyaan_detail', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('ref_kpi_pertanyaan_id')->unsigned();
          $table->foreign('ref_kpi_pertanyaan_id')->references('id')->on('ref_kpi_pertanyaan')->onDelete('cascade');
          $table->string('kpi');
          $table->string('bobot_kpi');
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
      Schema::dropIfExists('ref_kpi_pertanyaan_detail');
    }
}
