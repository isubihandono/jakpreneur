<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DropFieldPosterAndIdPelatihanKsbbOnRefPelatihanKolaborator extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_pelatihan_kolaborator', function (Blueprint $table) {
        $table->dropColumn('poster');
        $table->dropColumn('id_pelatihan_ksbb');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
