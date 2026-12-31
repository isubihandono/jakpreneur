<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserClickOtpTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_click_otp', function (Blueprint $table) {
          $table->increments('id');
          $table->string('nik');
          $table->string('ponsel');
          $table->integer('number');
          $table->string('type');
          $table->string('date_click');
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
        Schema::dropIfExists('user_click_otp');
    }
}
