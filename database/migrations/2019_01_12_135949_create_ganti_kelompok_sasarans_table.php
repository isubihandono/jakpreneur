<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGantiKelompokSasaransTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('ganti_kelompok_sasaran', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('pks_id')->unsigned();
      $table->foreign('pks_id')->references('id')->on('peserta_kelompok_sasaran')->onDelete('cascade');
      $table->integer('old_ks_id')->unsigned();
      $table->foreign('old_ks_id')->references('id')->on('ref_kelompok_sasaran');
      $table->integer('new_ks_id')->unsigned();
      $table->foreign('new_ks_id')->references('id')->on('ref_kelompok_sasaran');
      $table->integer('skpd_id')->unsigned(); //skpd tempat pendampingan yg dipilih peserta (bisa diganti oleh kasatpel/admin?)
      $table->foreign('skpd_id')->references('id')->on('ref_skpd');
      $table->string('status')->default('diajukan'); //status request: diajukan, disetujui, ditolak
      $table->datetime('tgl_validasi')->nullable();
      $table->text('catatan_validasi')->nullable();
      $table->integer('validated_by')->unsigned()->nullable(); //user kasatpel yang melakukan validasi
      $table->foreign('validated_by')->references('id')->on('users');
      $table->timestamps();

      $table->unique('pks_id'); //peserta hanya boleh mengajukan penggantian sekali
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('ganti_kelompok_sasaran');
  }
}
