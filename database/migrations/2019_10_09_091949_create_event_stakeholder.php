<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventStakeholder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_stakeholder', function (Blueprint $table) {
          $table->increments('id');
          $table->string('stakeholder')->nullable();
          $table->integer('kuota')->nullable();
          $table->integer('jenis')->nullable(); // 1 internal / 2external
          $table->integer('event_id')->unsigned();
          $table->foreign('event_id')->references('id')->on('ref_events')->onDelete('cascade');
          $table->boolean('is_confirmed',0)->nullable(); //1 yes, 0 no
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
        Schema::dropIfExists('event_stakeholder');
    }
}
