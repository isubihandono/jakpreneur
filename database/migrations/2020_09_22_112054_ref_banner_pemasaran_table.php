<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RefBannerPemasaranTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('ref_banner_pemasaran', function (Blueprint $table) {
        $table->increments('id');
        $table->string('title')->nullable();
        $table->text('desc')->nullable();
        $table->text('url')->nullable();
        $table->string('order');
        $table->boolean('active')->default(true);
        $table->timestamps();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::dropIfExists('ref_banner_pemasaran');
    }
}
