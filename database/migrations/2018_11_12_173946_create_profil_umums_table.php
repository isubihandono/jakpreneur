<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilUmumsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    //untuk user non petugas seperti gubernur, inspektorat, staf ahli
    Schema::create('profil_umum', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('skpd_id')->unsigned()->nullable(); //skpd penanggungjawab
      $table->foreign('skpd_id')->references('id')->on('ref_skpd');
      $table->string('uid')->unique();  //bisa nik bisa idphl bisa nrk bisa username bisa email
      $table->string('email');  //sync with user->email
      $table->string('ponsel', 32)->nullable(); //sync with user->ponsel
      $table->string('nama')->nullable(); //sync with user->name
      $table->string('alamat')->nullable(); //sync with user->alamat      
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
    Schema::dropIfExists('profil_umum');
  }
}
