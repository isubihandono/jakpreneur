<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTablePilihJenisUsaha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pilih_jenis_usaha', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('kbli_jenis_usaha_id')->unsigned()->nullable();
            $table->foreign('kbli_jenis_usaha_id')->references('id')->on('jenis_usaha_kbli')->onDelete('cascade');
            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('pilih_jenis_usaha');
    }
}
