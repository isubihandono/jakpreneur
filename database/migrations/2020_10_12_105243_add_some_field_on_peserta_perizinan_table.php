<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSomeFieldOnPesertaPerizinanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_perizinan', function (Blueprint $table) {
        $table->dateTime('tanggal_sk')->nullable();
        $table->string('masa_berlaku')->nullable();
        $table->string('lat')->nullable();
        $table->string('long')->nullable();
        $table->string('no_permohonan')->nullable();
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
        $table->dropColumn('tanggal_sk');
        $table->dropColumn('masa_berlaku');
        $table->dropColumn('lat');
        $table->dropColumn('long');
        $table->dropColumn('no_permohonan');
      });
    }
}
