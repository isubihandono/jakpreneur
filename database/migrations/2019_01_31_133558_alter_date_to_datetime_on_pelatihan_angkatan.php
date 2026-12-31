<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterDateToDatetimeOnPelatihanAngkatan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_pelatihan_angkatan', function (Blueprint $table) {
          $table->datetime('mulai')->change();
          $table->datetime('selesai')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ref_pelatihan_angkatan', function (Blueprint $table) {
            //
        });
    }
}
