<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnKasatpelPendampingIsValidatedOnRefEvent extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_events', function (Blueprint $table) {
          $table->string('kasatpel')->nullable();
          $table->string('pendamping')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ref_events', function (Blueprint $table) {

        });
    }
}
