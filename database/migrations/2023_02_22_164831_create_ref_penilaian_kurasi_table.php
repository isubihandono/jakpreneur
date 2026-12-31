<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefPenilaianKurasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('ref_penilaian_kurasi', function (Blueprint $table) {
        $table->increments('id');
        $table->string('nama');
        $table->string('field')->nullable();
        $table->text('deskripsi')->nullable();
        $table->string('type')->nullable();
        $table->string('kategori')->nullable();
        $table->text('options')->nullable();
        $table->boolean('note')->default(false);
        $table->boolean('active')->default(true);
        $table->timestamps();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::dropIfExists('ref_penilaian_kurasi');
    }
}
