<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableUsersReaktivasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_reaktivasi', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nik', 17)->nullable();
            $table->string('nomor_whatsapp', 13)->nullable();
            $table->boolean('aktivasi_whatsapp')->default(false);
            $table->string('email')->nullable();
            $table->boolean('aktivasi_email')->default(false);
            $table->boolean('form_aktivasi')->default(false);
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
        Schema::dropIfExists('users_reaktivasi');
    }
}
