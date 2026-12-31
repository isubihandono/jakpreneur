<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilMeningkatkanUsahasTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
      //isian wajib diisi karena sudah ada usaha
    Schema::create('profil_meningkatkan_usaha', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('jenis_usaha_id')->unsigned()->nullable();
      $table->foreign('jenis_usaha_id')->references('id')->on('ref_jenis_usaha')->onDelete('set null');
      $table->string('nama_usaha')->nullable(); //nama toko/warung/tempat usaha/pt/cv
      $table->string('ijin_usaha')->nullable(); //nomor ijin usaha
      $table->double('omzet_perbulan')->nullable(); //omzet terakhir
      $table->double('omzet_target')->nullable(); //omzet yang ingin dicapai
      $table->string('komunitas')->nullable();  //komunitas penggerak wirausaha
      $table->string('npwp')->nullable();
      $table->integer('dinas_pembina_id')->unsigned()->nullable();  //referensi ke skpd pembina jika ada
      $table->text('keterangan')->nullable();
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
    Schema::dropIfExists('profil_meningkatkan_usaha');
  }
}
