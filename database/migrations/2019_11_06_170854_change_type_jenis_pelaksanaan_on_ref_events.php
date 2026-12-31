<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeTypeJenisPelaksanaanOnRefEvents extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_events', function (Blueprint $table) {
          $table->dateTime('jadwal_pelaksanaan_mulai')->change();
          $table->dateTime('jadwal_pelaksanaan_selesai')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
