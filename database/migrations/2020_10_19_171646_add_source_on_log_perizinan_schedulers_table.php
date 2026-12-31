<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSourceOnLogPerizinanSchedulersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('log_perizinan_schedulers', function (Blueprint $table) {
        $table->string('source')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('log_perizinan_schedulers', function (Blueprint $table) {
        $table->dropColumn('source');
      });
    }
}
