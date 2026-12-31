<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIsTugasOnProfilKasatpel extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profil_kasatpel', function (Blueprint $table) {
            $table->char('is_tugas')->default(0)->after('active');  //supported profil: ProfilMencariKerja, ProfilMulaiUsaha, ProfilMeningkatkanUsaha
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profil_kasatpel', function (Blueprint $table) {
            //
        });
    }
}
