<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTargetHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('target_history', function (Blueprint $table) {
            $table->string('jenis');
            $table->dateTime('waktu');
            $table->integer('skpd_id');
            $table->integer('target_sebelumnya')->nullable();
            $table->integer('target');
            $table->integer('tahun');
            $table->integer('ref_target_id')->nullable();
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
        Schema::dropIfExists('target_history');
    }
}
