<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusOnPesertaKurasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_kurasi', function (Blueprint $table) {
        $table->integer('status')->nullable()->default(0)->comment('Status keikutsertaan: 0. Menunggu, 1. Ikut, 2. Tidak Ikut ');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('peserta_kurasi', function (Blueprint $table) {
        $table->dropColumn('status');
      });
    }
}
