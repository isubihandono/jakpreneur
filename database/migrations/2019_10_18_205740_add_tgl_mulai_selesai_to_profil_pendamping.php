<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTglMulaiSelesaiToProfilPendamping extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profil_pendamping', function (Blueprint $table) {
          $table->date('tgl_mulai')->nullable();  //tanggal mulai kontrak
          $table->date('tgl_selesai')->nullable();  //tanggal selesai kontrak
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profil_pendamping', function (Blueprint $table) {
            //
        });
    }
}
