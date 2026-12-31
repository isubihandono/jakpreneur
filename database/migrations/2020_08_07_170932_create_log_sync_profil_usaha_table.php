<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogSyncProfilUsahaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_sync_profil_usaha', function (Blueprint $table) {
            $table->increments('id');
            $table->string('peserta_id');
            $table->string('profil_usaha_id');
            $table->string('ip_address');
            $table->string('response');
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
        Schema::dropIfExists('log_sync_profil_usaha');
    }
}
