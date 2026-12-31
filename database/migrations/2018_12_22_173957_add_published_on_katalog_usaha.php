<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPublishedOnKatalogUsaha extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('katalog_usaha', function (Blueprint $table) {
      $table->boolean('published')->default(false); //true maka tampil di frontpage. field ini diset oleh pendamping
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('katalog_usaha', function (Blueprint $table) {
            //
    });
  }
}
