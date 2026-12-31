<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldKategoriPemasaranOnKatalogUsahaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('katalog_usaha', function (Blueprint $table) {
        $table->integer('kategori_pemasaran')->nullable();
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
        $table->dropColumn('kategori_pemasaran');
      });
    }
}
