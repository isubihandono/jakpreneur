<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCategoryFieldOnRefKriteriaKurasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('ref_kriteria_kurasi', function (Blueprint $table) {
        $table->string('kategori')->nullable()->comment('Kategori dari kriteria');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('ref_kriteria_kurasi', function (Blueprint $table) {
        $table->dropColumn('kategori');
      });
    }
}
