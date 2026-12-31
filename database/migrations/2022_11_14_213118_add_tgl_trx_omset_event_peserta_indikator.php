<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTglTrxOmsetEventPesertaIndikator extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('event_peserta_indikators', function (Blueprint $table) {
        $table->date('tgl_trx_omset')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('event_peserta_indikators', function (Blueprint $table) {
        $table->dropColumn('tgl_trx_omset');
      });
    }
}
