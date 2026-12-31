<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldKesimpulanOnIdentifikasiPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_identifikasi', function (Blueprint $table) {
        $table->string('usaha_operasional')->nullable();
        $table->integer('jml_produk_eorder')->nullable();
        $table->string('use_app_pkt')->nullable();
        $table->string('open_app_pkt')->nullable()->comment('1 = 1 hari, 2 = 1 minggu, 3 = 1 bulan, 4 = 1 tahun');
        $table->string('kendala')->nullable();
        $table->text('kendala_pengoprasian')->nullable();
        $table->text('saran_pengembangan_app')->nullable();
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
        $table->dropColumn('usaha_operasional');
        $table->dropColumn('jml_produk_eorder');
        $table->dropColumn('use_app_pkt');
        $table->dropColumn('open_app_pkt');
        $table->dropColumn('kendala');
        $table->dropColumn('kendala_pengoprasian');
        $table->dropColumn('saran_pengembangan_app');
      });
    }
}
