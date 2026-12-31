<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTerdaftarPktOnPesertaPraPktTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_pra_pkt', function (Blueprint $table) {
        $table->boolean('terdaftar_pkt')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('peserta_pra_pkt', function (Blueprint $table) {
        $table->dropColumn('terdaftar_pkt');
      });
    }
}
