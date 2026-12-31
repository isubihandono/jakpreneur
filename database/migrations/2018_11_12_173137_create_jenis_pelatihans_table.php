<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJenisPelatihansTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('ref_jenis_pelatihan', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('skpd_id')->unsigned(); //skpd penanggungjawab
      $table->foreign('skpd_id')->references('id')->on('ref_skpd');
      $table->string('nama')->unique();
      $table->text('keterangan')->nullable();
      $table->boolean('active')->default(true);
      $table->string('validator')->default('kasatpel'); //yg memvalidasi berkas pendaftaran pelatihan: kasatpel, pendamping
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
    Schema::dropIfExists('jenis_pelatihan');
  }
}
