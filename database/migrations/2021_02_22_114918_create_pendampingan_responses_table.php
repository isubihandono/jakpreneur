<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePendampinganResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pendampingan_responses', function (Blueprint $table) {
            $table->increments('id');
            $table->increments('pendampingan_id');  //fk pendampingan_requests
            $table->foreign('pendampingan_id')->references('id')->on('pendampingan_requests')->onDelete('cascade');
            $table->increments('peserta_id');
            $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
            $table->increments('pendamping_id');
            $table->foreign('pendamping_id')->references('id')->on('profil_pendamping')->onDelete('cascade');
            $table->string('deskripsi',4000); //oracle max varchar2 size 4000
            $table->integer('rating')->default(0);  //1,2,3,4,5
            $table->string('saran')->nullable(); //saran peserta saat kasih rating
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
        Schema::dropIfExists('pendampingan_responses');
    }
}
