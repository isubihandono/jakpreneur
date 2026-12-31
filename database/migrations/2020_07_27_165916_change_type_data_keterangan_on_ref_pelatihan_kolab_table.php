<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeTypeDataKeteranganOnRefPelatihanKolabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_pelatihan_kolaborator', function (Blueprint $table) {
        $table->text('keterangan_pelatihan')->nullable()->change();
        $table->text('lokasi_pelatihan')->nullable()->change();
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
