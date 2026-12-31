<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusMenyetujuiOnLogPengajuanPindahSkpdTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('log_pengajuan_pindah_skpd', function (Blueprint $table) {
        $table->boolean('status_menyetujui')->nullable()->comment('status untuk menyetujui pindah skpd lama');
        $table->text('catatan_skpd')->nullable();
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
        $table->dropColumn('status_menyetujui');
        $table->text('catatan_skpd')->nullable();
      });
    }
}
