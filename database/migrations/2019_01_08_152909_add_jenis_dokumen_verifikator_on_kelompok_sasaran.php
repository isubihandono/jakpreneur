<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddJenisDokumenVerifikatorOnKelompokSasaran extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ref_kelompok_sasaran', function (Blueprint $table) {
          $table->string('verifikator')->default('pendamping'); //yg memverifikasi berkas pendaftaran pelatihan: kasatpel (pencari kerja), pendamping (wirausaha)
          $table->integer('pelatihan_dokumen_id')->unsigned()->nullable(); //jenis pelatihan dokumen ceklis
          $table->foreign('pelatihan_dokumen_id')->references('id')->on('ref_pelatihan_dokumen');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ref_kelompok_sasaran', function (Blueprint $table) {
            //
        });
    }
}
