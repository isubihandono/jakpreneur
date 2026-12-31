<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIkutEventOnPesertaKurasiDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_kurasi_detail', function (Blueprint $table) {
        $table->integer('ikut_event')->nullable()->comment('Status keikutsertaan: 1. Event Nasional, 2. Event Internasional');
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
        $table->dropColumn('ikut_event');
      });
    }
}
