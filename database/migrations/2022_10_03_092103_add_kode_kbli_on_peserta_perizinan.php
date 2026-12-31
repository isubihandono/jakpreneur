<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddKodeKbliOnPesertaPerizinan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_perizinan', function (Blueprint $table) {
        $table->string('kode_kbli')->nullable()->after('no_permohonan');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('peserta_perizinan', function (Blueprint $table) {
        $table->dropColumn('kode_kbli');
      });
    }
}
