<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldKeteranganOnPesertaPraPktTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_pra_pkt', function (Blueprint $table) {
        $table->text('keterangan')->nullable();
        $table->boolean('is_active')->nullable()->default(true);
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
        $table->dropColumn('keterangan');
        $table->dropColumn('is_active');
      });
    }
}
