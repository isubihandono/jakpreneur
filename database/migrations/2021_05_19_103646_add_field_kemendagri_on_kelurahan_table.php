<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldKemendagriOnKelurahanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_kelurahan', function (Blueprint $table) {
        $table->char('id_kemendagri', 10)->nullable();
        $table->char('id_kecamatan_kemendagri', 7)->nullable();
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
      Schema::table('ref_kelurahan', function (Blueprint $table) {
        $table->dropColumn('id_kemendagri');
        $table->dropColumn('id_kecamatan_kemendagri');
        $table->dropColumn('nama_kemendagri');
      });
    }
}
