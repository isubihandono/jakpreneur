<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilKasatpelsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('profil_kasatpel', function (Blueprint $table) {
      $table->increments('id');
      $table->string('kode_skpd'); //skpd penanggungjawab
      $table->foreign('kode_skpd')->references('kode')->on('ref_skpd');
      $table->string('nrk')->unique();
      $table->string('email');  //sync with user->email
      $table->string('ponsel', 32)->nullable(); //sync with user->ponsel
      $table->string('nama')->nullable(); //sync with user->name
      $table->string('alamat')->nullable(); //sync with user->alamat      
      $table->boolean('active')->default(true);
      $table->string('jabatan')->nullable();
      $table->string('eselon')->nullable();
      $table->string('pangkat')->nullable();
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
    Schema::dropIfExists('profil_kasatpel');
  }
}
