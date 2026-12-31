<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersQrisTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('users_qris', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('profil_usaha_id')->unsigned()->nullable();
      $table->foreign('profil_usaha_id')->references('id')->on('users_profil_usaha')->onDelete('cascade');
      $table->integer('user_id')->unsigned();
      $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

      $table->string('path_photo_ktp')->nullable();
      $table->string('path_photo_user')->nullable();
      $table->string('path_photo_product')->nullable();
      $table->integer('ms_identification_number_type_id')->unsigned();
      $table->string('identification_number')->nullable();
      $table->integer('ms_bank_id')->unsigned();
      $table->string('name_bank')->nullable();
      $table->string('account_holder_info')->nullable();
      $table->string('account_holder_name')->nullable();
      $table->integer('ms_business_type_id')->unsigned();
      $table->string('name_business_type')->nullable();
      $table->integer('ms_business_criteria_id')->unsigned();
      $table->string('name_business_criteria')->nullable();
      $table->double('account_number', 25, 0)->nullable();
      $table->integer('ms_ownership_status_id')->unsigned();
      $table->string('name_ownership_status')->nullable();
      $table->boolean('email_confirmation')->default(false);
      $table->binary('photo_selfie')->nullable();
      $table->string('url_qris', 255)->nullable();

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
    Schema::dropIfExists('users_qris');
  }
}
