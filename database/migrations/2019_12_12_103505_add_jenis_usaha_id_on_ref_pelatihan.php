<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddJenisUsahaIdOnRefPelatihan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_pelatihan', function (Blueprint $table) {
        $table->integer('jenis_usaha_id')->unsigned()->nullable();
        $table->foreign('jenis_usaha_id')->references('id')->on('ref_jenis_usaha');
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
