<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
  /**
   * Run the migrations.
   */
  public function up()
  {
    Schema::create('users', function (Blueprint $table) {
      $table->increments('id');
      $table->string('username')->unique();
      $table->string('name'); //nama lengkap
      $table->string('alamat')->nullable();
      $table->string('email')->nullable();
      $table->string('ponsel')->nullable();
      $table->timestamp('email_verified_at')->nullable();
      $table->string('password');
      $table->nullableMorphs('profil');  //morphto peserta/masyarakat,kasatpel/pns,pendamping/phl, umum
      $table->rememberToken();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down()
  {
    Schema::dropIfExists('users');
  }
}
