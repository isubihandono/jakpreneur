<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrganisasisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_organisasi', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('ukpd_id')->unsigned()->nullable();
            $table->foreign('ukpd_id')->references('id')->on('ref_ukpd')->onDelete('set null');
            $table->integer('skpd_id')->unsigned()->nullable();
            $table->foreign('skpd_id')->references('id')->on('ref_skpd')->onDelete('set null');
            $table->integer('uke_id')->unsigned()->nullable();
            $table->foreign('uke_id')->references('id')->on('ref_uke')->onDelete('set null');
            $table->timestamps();

            $table->unique(['ukpd_id','skpd_id','uke_id'], 'idx_u_s_u');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ref_organisasi');
    }
}
