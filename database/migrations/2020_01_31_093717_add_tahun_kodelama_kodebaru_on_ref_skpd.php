<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTahunKodelamaKodebaruOnRefSkpd extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_skpd', function (Blueprint $table) {
          $table->integer('id_induk')->nullable()->change();
          $table->integer('tahun_aktif')->nullable();
          $table->string('kode_lama')->nullable();
          $table->string('kode_baru')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('ref_skpd', function (Blueprint $table) {

      });
    }
}
