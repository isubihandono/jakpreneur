<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddHargaNormal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pasarjaya_cl', function (Blueprint $table) {
          $table->string('harga_normal')->nullable()->after('cash');
          $table->string('diskon')->nullable()->after('harga_normal');
          $table->string('harga_transaksi')->nullable()->after('diskon');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pasarjaya_cl', function (Blueprint $table) {
          $table->dropColumn('harga_normal');
          $table->dropColumn('diskon');
          $table->dropColumn('harga_transaksi');
        });
    }
}
