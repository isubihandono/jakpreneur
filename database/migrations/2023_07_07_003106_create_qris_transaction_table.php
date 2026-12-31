<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateQrisTransactionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qris_transaction', function (Blueprint $table) {
            $table->increments('id');
            $table->dateTime('trx_time');
            $table->string('trx_id');
            $table->string('merchant_name');
            $table->string('terminal_id');
            $table->string('phone_no')->nullable();
            $table->integer('trx_amount');
            $table->string('owner_nik');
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
        Schema::dropIfExists('qris_transaction');
    }
}
