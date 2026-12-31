<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RefCategoryPilihanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('ref_category_pilihan', function (Blueprint $table) {
        $table->increments('id');
        $table->integer('jenis_usaha_id');
        $table->string('background_color');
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
      Schema::dropIfExists('ref_category_pilihan');
    }
}
