<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class KpiPenilaianDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kpi_penilaian_detail', function(Blueprint $table) {
          $table->increments('id');
          $table->integer('kpi_id')->unsigned();
          $table->foreign('kpi_id')->references('id')->on('kpi_penilaian')->onDelete('cascade');
          $table->integer('ref_kpi_pertanyaan_det_id')->unsigned();
          $table->foreign('ref_kpi_pertanyaan_det_id')->references('id')->on('ref_kpi_pertanyaan_detail')->onDelete('cascade');
          $table->string('target');
          $table->string('realisasi')->nullable();
          $table->boolean('validasi')->default(false);
          $table->string('bulan', 6);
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
      Schema::dropIfExists('kpi_penilaian_detail');
    }
}
