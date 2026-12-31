<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddOmsetAsetOnPesertaKlasifikasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_klasifikasi', function (Blueprint $table) {
        $table->float('omset', 38, 0)->nullable();
        $table->float('aset', 38, 0)->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('peserta_klasifikasi', function (Blueprint $table) {
        $table->dropColumn('omset');
        $table->dropColumn('aset');
      });
    }
}
