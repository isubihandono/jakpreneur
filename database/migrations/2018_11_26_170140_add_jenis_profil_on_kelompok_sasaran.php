<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddJenisProfilOnKelompokSasaran extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_kelompok_sasaran', function (Blueprint $table) {
            $table->string('jenis_profil')->default('ProfilMulaiUsaha')->after('active');  //supported profil: ProfilMencariKerja, ProfilMulaiUsaha, ProfilMeningkatkanUsaha
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ref_kelompok_sasaran', function (Blueprint $table) {
            //
        });
    }
}
