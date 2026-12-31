<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnOnPesertaKatalog extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('katalog_usaha', function (Blueprint $table) {
          $table->integer('peserta_id')->unsigned();
          $table->foreign('peserta_id')->references('id')->on('profil_peserta')->onDelete('cascade');
          $table->boolean('active')->default(true);
          $table->string('website')->nullable();

          $table->text('keterangan')->nullable()->change();
          $table->string('alamat')->nullable()->change();
          $table->string('telp')->nullable()->change();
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
