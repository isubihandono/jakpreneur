<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColsOnSkpd extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_skpd', function (Blueprint $table) {
          $table->char('komisi',1)->nullable()->after('active');
          $table->char('bidang',1)->nullable()->after('active');
          $table->char('wilayah',1)->nullable()->after('active');
          $table->boolean('is_uke')->default(false)->after('active');
          $table->boolean('is_ukpd')->default(false)->after('active');
          $table->boolean('is_skpd')->default(true)->after('active');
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
            //
        });
    }
}
