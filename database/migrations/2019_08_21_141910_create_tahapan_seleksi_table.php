<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTahapanSeleksiTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('ref_tahapan_seleksi', function (Blueprint $table) {
      $table->increments('id');
      $table->string('nama');
      $table->integer('urutan');
      $table->text('keterangan')->nullable();
      $table->boolean('active')->nullable()->default(true);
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
    Schema::dropIfExists('ref_tahapan_seleksi');
  }
}
