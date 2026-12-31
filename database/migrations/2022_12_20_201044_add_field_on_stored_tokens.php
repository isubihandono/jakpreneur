<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldOnStoredTokens extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('stored_tokens', function (Blueprint $table) {
        $table->string('account_id')->nullable();
        $table->string('app')->nullable();
        $table->integer('expires_in')->nullable();
        $table->string('username')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('stored_tokens', function (Blueprint $table) {
        $table->dropColumn('account_id');
        $table->dropColumn('app');
        $table->dropColumn('expires_in');
        $table->string('username')->nullable();
      });
    }
}
