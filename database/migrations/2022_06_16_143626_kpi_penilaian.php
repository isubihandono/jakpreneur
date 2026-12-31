<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class KpiPenilaian extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kpi_penilaian', function (Blueprint $table) {
          $table->increments('id');
          $table->boolean('is_approve')->default(false);
          $table->integer('pendamping_id')->unsigned();
          $table->foreign('pendamping_id')->references('id')->on('profil_pendamping')->onDelete('cascade');
          $table->integer('approve_by')->unsigned()->nullable();
          $table->foreign('approve_by')->references('id')->on('profil_kasatpel')->onDelete('cascade');
          $table->date('approve_at')->nullable();
          $table->string('tahun', 4)->nullable();
          $table->string('skor_akhir')->nullable();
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
      Schema::dropIfExists('kpi_penilaian');
    }
}
