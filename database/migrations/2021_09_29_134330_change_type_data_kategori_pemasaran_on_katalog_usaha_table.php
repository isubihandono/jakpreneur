<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeTypeDataKategoriPemasaranOnKatalogUsahaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('katalog_usaha', function (Blueprint $table) {
        DB::transaction(function () {
          DB::statement('ALTER TABLE katalog_usaha MODIFY (KATEGORI_PEMASARAN VARCHAR2(191) DEFAULT NULL)');
        });
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('katalog_usaha', function (Blueprint $table) {
        //
      });
    }
}
