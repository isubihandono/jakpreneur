<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIsPelatihanKsbbOnRefPelatihanKolaborator extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_pelatihan_kolaborator', function (Blueprint $table) {
        $table->dateTime('tanggal_pelatihan_selesai')->after('tanggal_pelatihan');
        $table->boolean('is_pelatihan_ksbb')->default(false);
        $table->string('poster', 255)->nullable();
        $table->string('id_pelatihan_ksbb')->nullable();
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
