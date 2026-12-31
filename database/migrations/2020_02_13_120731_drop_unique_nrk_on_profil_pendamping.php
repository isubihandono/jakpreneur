<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DropUniqueNrkOnProfilPendamping extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('profil_pendamping', function (Blueprint $table) {
        $table->dropUnique(['idphl']);
        $table->index(['idphl']);
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('profil_pendamping', function (Blueprint $table) {
      });
    }
}
