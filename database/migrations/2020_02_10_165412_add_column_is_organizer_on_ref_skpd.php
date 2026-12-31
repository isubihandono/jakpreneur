<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnIsOrganizerOnRefSkpd extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_skpd', function (Blueprint $table) {
          $table->boolean('is_organizer', 0)->nullable(); //1 yes, 0 no
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ref_skpd', function (Blueprint $table) {
        });
    }
}
