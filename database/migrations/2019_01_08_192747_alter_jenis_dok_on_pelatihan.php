<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterJenisDokOnPelatihan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_pelatihan', function (Blueprint $table) {
          $table->integer('jenis_pelatihan_id')->unsigned()->nullable()->change(); //jenis pelatihan
          $table->integer('pelatihan_dokumen_id')->unsigned()->nullable()->change(); //jenis pelatihan dokumen ceklis
          $table->string('validator')->default('pendamping')->nullable()->change(); //yg memvalidasi berkas pendaftaran pelatihan: kasatpel, pendamping
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ref_pelatihan', function (Blueprint $table) {
            //
        });
    }
}
