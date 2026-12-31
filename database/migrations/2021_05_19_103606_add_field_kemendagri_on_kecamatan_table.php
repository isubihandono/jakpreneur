<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldKemendagriOnKecamatanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_kecamatan', function (Blueprint $table) {
        $table->char('id_kemendagri', 7)->nullable();
        $table->char('id_kabupaten_kemendagri', 4)->nullable();
        $table->string('nama_kemendagri')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('ref_kecamatan', function (Blueprint $table) {
        $table->dropColumn('id_kemendagri');
        $table->dropColumn('id_kabupaten_kemendagri');
        $table->dropColumn('nama_kemendagri');
      });
    }
}
