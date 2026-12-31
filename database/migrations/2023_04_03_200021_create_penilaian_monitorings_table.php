<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePenilaianMonitoringsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('penilaian_monitoring', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('monitoring_bantuan_usaha_id')->unsigned();
            $table->foreign('monitoring_bantuan_usaha_id')->references('id')->on('monitoring_bantuan_usaha')->onDelete('cascade');
            $table->string('pertanyaan_monitoring')->nullable();
            $table->string('hasil_monitoring')->nullable();
            $table->string('catatan')->nullable();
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
        Schema::dropIfExists('penilaian_monitoring');
    }
}
