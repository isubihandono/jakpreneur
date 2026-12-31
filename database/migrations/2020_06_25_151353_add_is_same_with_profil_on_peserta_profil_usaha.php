<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIsSameWithProfilOnPesertaProfilUsaha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_profil_usaha', function (Blueprint $table) {
        $table->string('provinsi_id')->nullable()->change();
        $table->string('kabupaten_id')->nullable()->change();
        $table->string('kecamatan_id')->nullable()->change();
        $table->string('kelurahan_id')->nullable()->change();
        $table->boolean('alamat_rumah')->default(false)->comment('1 = Sama dengan alamat rumah, 0 = Berbeda dengan alamat rumah');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
