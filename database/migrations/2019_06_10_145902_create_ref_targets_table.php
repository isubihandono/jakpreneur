<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTargetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_target', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('skpd_id')->unsigned()->nullable(); //skpd penanggungjawab
            $table->foreign('skpd_id')->references('id')->on('ref_skpd');
            $table->integer('tahun');
            $table->integer('target');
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
        Schema::dropIfExists('ref_targets');
    }
}
