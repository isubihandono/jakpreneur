<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCatatanApprovalToRekrutmenSeleksi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rekrutmen_seleksi', function (Blueprint $table) {
          $table->text('catatan')->nullable(); //catatan jika request publish ditolak oleh admin pusat
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rekrutmen_seleksi', function (Blueprint $table) {
            //
        });
    }
}
