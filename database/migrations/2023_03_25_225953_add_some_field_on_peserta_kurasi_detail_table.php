<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSomeFieldOnPesertaKurasiDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_kurasi_detail', function (Blueprint $table) {
        $table->integer('nilai_wawancara')->nullable()->comment('Nilai dari wawancara');
        $table->float('nilai_keseluruhan', 126)->nullable()->comment('Penilaian Peserta Secara Keseluruhan (100 %)');
        $table->string('nilai_akhir')->nullable()->comment('Nilai Akhir akan diconvert ke grade A, B, C');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('peserta_kurasi_detail', function (Blueprint $table) {
        $table->dropColumn('nilai_wawancara');
        $table->dropColumn('nilai_keseluruhan');
        $table->dropColumn('nilai_akhir');
      });
    }
}
