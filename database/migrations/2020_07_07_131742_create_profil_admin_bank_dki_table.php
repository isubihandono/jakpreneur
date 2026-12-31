<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilAdminBankDkiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profil_admin_dki', function (Blueprint $table) {
          $table->increments('id');
          $table->string('username');
          $table->string('nama');
          $table->string('email');
          $table->string('ponsel', 32)->nullable();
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
        Schema::dropIfExists('profil_admin_dki');
    }
}
