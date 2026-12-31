<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPendampingIdOnIdentifikasiPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_identifikasi', function (Blueprint $table) {
        $table->integer('pendamping_id')->nullable()->after('profil_usaha_id');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('peserta_identifikasi', function (Blueprint $table) {
        $table->dropColumn('pendamping_id');
      });
    }
}
