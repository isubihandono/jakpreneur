<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldCatatanOnPengajuanPindahSkpdTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('log_pengajuan_pindah_skpd', function (Blueprint $table) {
        $table->text('catatan')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('log_pengajuan_pindah_skpd', function (Blueprint $table) {
        $table->dropColumn('catatan');
      });
    }
}
