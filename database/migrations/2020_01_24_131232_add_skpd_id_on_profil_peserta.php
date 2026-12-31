<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSkpdIdOnProfilPeserta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profil_peserta', function (Blueprint $table) {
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
        Schema::table('profil_peserta', function (Blueprint $table) {
            //
        });
    }
}
