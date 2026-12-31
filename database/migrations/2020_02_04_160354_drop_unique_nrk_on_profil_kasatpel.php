<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DropUniqueNrkOnProfilKasatpel extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('profil_kasatpel', function (Blueprint $table) {
        $table->dropUnique(['nrk']);
        $table->index(['nrk']);
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('profil_kasatpel', function (Blueprint $table) {
      });
    }
}
