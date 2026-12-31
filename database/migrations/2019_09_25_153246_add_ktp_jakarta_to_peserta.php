<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddKtpJakartaToPeserta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profil_peserta', function (Blueprint $table) {
          $table->boolean('ktp_jakarta')->default(true);   //true jika ktp jakarta,false jika bukan ktp jakarta dengan mengecek nik ke dukcapil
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
