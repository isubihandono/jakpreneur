<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRealisasiActive extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('kpi_penilaian_detail', function (Blueprint $table) {
        $table->integer('realisasi_active')->default(0)->after('realisasi');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kpi_penilaian_detail', function (Blueprint $table) {
          $table->dropColumn('realisasi_active');
        });
    }
}
