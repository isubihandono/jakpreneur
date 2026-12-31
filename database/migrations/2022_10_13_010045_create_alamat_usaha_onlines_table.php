<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlamatUsahaOnlinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alamat_usaha_online', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('profil_usaha_id')->unsigned()->nullable();
            $table->foreign('profil_usaha_id')->references('id')->on('users_profil_usaha')->onDelete('cascade');
            $table->string('media_pemasaran')->nullable();
            $table->string('nama_usaha')->nullable();
            $table->string('url')->nullable();
            $table->boolean('verifikasi')->default(0);
            $table->string('verif_by')->nullable();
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
        Schema::dropIfExists('alamat_usaha_online');
    }
}
