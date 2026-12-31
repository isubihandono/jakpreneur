<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddJenisUsahaOnRefPelatihanKolaboratorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_pelatihan_kolaborator', function (Blueprint $table) {
        $table->integer('jenis_usaha_id')->unsigned()->nullable()->after('lokasi_pelatihan');
        $table->foreign('jenis_usaha_id')->references('id')->on('ref_jenis_usaha')->onDelete('set null');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('ref_pelatihan_kolaborator', function (Blueprint $table) {
        $table->dropColumn('jenis_usaha_id');
      });
    }
}
