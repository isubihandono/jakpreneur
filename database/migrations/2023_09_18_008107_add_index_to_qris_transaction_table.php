<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIndexToQrisTransactionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('qris_transaction', function (Blueprint $table) {
        $table->index(['trx_id', 'phone_no', 'owner_nik']);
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
          $table->dropIndex(['trx_id', 'phone_no', 'owner_nik']);
        });
    }
}