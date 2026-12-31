<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCountableFieldOnRefPenilaianKurasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_penilaian_kurasi', function (Blueprint $table) {
        $table->boolean('countable')->default(false)->comment('Apakah pertanyaan mempunyai nilai dan dapat dihitung');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('ref_penilaian_kurasi', function (Blueprint $table) {
        $table->dropColumn('countable');
      });
    }
}
