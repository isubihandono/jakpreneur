<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldKemendagriOnProvinsiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_provinsi', function (Blueprint $table) {
        $table->char('id_kemendagri', 2)->nullable();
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
      Schema::table('ref_provinsi', function (Blueprint $table) {
        $table->dropColumn('id_kemendagri');
        $table->dropColumn('nama_kemendagri');
      });
    }
}
