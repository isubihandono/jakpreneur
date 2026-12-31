<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldTypeOnRefBannerPemasaranTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_banner_pemasaran', function (Blueprint $table) {
        $table->integer('type')->nullable()->comment('1:Banner Slider, 2:Banner Event Hero');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('ref_banner_pemasaran', function (Blueprint $table) {
        $table->dropColumn('type');
      });
    }
}
