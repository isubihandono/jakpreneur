<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusOnUsersQris extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('users_qris', function (Blueprint $table) {
      $table->boolean('verified')->default(false);
      $table->boolean('rejected')->default(false);
      $table->integer('verified_by')->unsigned()->nullable();
      $table->foreign('verified_by')->references('id')->on('users')->onDelete('cascade');
      $table->integer('rejected_by')->unsigned()->nullable();
      $table->foreign('rejected_by')->references('id')->on('users')->onDelete('cascade');
      $table->string('reason_rejected')->nullable();
      $table->timestamp('verified_at')->nullable();
      $table->timestamp('rejected_at')->nullable();
      $table->string('registration_source')->nullable();
      $table->json('registration_json')->nullable();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
  }
}
