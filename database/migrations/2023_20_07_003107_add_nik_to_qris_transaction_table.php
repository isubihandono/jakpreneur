<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNikToQrisTransactionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('qris_transaction', function (Blueprint $table) {
        $table->string('owner_nik')->after('trx_amount');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('qris_transaction', function (Blueprint $table) {
          $table->dropColumn('owner_nik');
        });
    }
}