<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAsetTetapAsetTidakTetapTenagaKerjaOnProfilMeningkatkanUsaha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('profil_meningkatkan_usaha', function (Blueprint $table) {
        $table->string('aset_tetap')->nullable();
        $table->string('aset_tidak_tetap')->nullable();
        $table->string('tenaga_kerja')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('profil_meningkatkan_usaha', function (Blueprint $table) {

      });
    }
}
