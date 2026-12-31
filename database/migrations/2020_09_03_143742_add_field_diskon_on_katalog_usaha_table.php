<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldDiskonOnKatalogUsahaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('katalog_usaha', function (Blueprint $table) {
        $table->boolean('diskon')->default(false);
        $table->integer('fieldDiskon')->nullable()->comment('menentukan berapa % diskon produk');
        $table->double('harga_diskon')->nullable();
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
      });
    }
}
