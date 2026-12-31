<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSkpdIdOnRegistrasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('peserta_registrasi', function (Blueprint $table) {
            $table->integer('skpd_id')->unsigned()->nullable(); //skpd penanggungjawab
            $table->foreign('skpd_id')->references('id')->on('ref_skpd');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('peserta_registrasi', function (Blueprint $table) {
            //
        });
    }
}
