<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddKelurahanKecamatanKabupatenProvinsiOnKatalogUsaha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('katalog_usaha', function (Blueprint $table) {
        $table->char('provinsi_id', 2)->nullable();
        $table->char('kabupaten_id', 4)->nullable();
        $table->char('kecamatan_id', 7)->nullable();
        $table->char('kelurahan_id', 10)->nullable();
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
