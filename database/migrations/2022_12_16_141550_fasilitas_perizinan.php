<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class FasilitasPerizinan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('fasilitas_perizinan', function(Blueprint $table){
        $table->increments('id');
        $table->string('title')->nullable();
        $table->string('urutan_id')->nullable();
        $table->text('description')->nullable();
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
      Schema::dropIfExists('fasilitas_perizinan');
    }
}
