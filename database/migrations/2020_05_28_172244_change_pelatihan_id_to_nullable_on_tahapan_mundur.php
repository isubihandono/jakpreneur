<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangePelatihanIdToNullableOnTahapanMundur extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tahapan_mundur', function (Blueprint $table) {
          $table->integer('pelatihan_id')->nullable()->unsigned()->change(); //pelatihan
          $table->integer('created_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tahapan_mundur', function (Blueprint $table) {
            //
        });
    }
}
