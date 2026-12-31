<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBerkasFieldOnPelatihan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_pelatihan', function (Blueprint $table) {
          $table->datetime('berkas_mulai')->nullable();
          $table->datetime('berkas_selesai')->nullable();
          $table->string('berkas_lokasi')->nullable();
          $table->text('berkas_keterangan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ref_pelatihan', function (Blueprint $table) {
            //
        });
    }
}
