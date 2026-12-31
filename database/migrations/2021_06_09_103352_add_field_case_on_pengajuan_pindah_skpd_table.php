<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldCaseOnPengajuanPindahSkpdTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('log_pengajuan_pindah_skpd', function (Blueprint $table) {
        $table->integer('tipe_pengajuan')->nullable();
        $table->integer('verified_by')->nullable();
        $table->timestamp('verified_at')->nullable();
        $table->integer('validated_by')->nullable();
        $table->timestamp('validated_at')->nullable();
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
