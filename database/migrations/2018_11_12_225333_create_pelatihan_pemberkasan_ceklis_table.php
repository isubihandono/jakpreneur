<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanPemberkasanCeklisTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    //media dokumen ceklis, terpisah dari dokumen pemberkasan
    Schema::create('pelatihan_pemberkasan_ceklis', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('pelatihan_pemberkasan_id')->unsigned();
      $table->foreign('pelatihan_pemberkasan_id')->references('id')->on('pelatihan_pemberkasan')->onDelete('cascade');
      $table->integer('pelatihan_dokumen_ceklis_id')->unsigned();
      $table->foreign('pelatihan_dokumen_ceklis_id')->references('id')->on('ref_pelatihan_dokumen_ceklis');
      $table->boolean('ceklis')->default(false);  //true berarti dokumen ada
      $table->text('keterangan')->nullable();
      $table->timestamps();

      $table->unique(['pelatihan_pemberkasan_id','pelatihan_dokumen_ceklis_id'], 'idx_ppc_pp_pdc');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('pelatihan_pemberkasan_ceklis');
  }
}
