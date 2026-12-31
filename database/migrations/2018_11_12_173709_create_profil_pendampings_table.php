<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilPendampingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profil_pendamping', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('skpd_id')->unsigned(); //skpd penanggungjawab
            $table->foreign('skpd_id')->references('id')->on('ref_skpd');
            $table->string('idphl')->unique();  //bisa nik bisa phl
            $table->string('email');  //sync with user->email
            $table->string('ponsel',32); //sync with user->ponsel
            $table->string('nama')->nullable(); //sync with user->name
            $table->string('alamat')->nullable(); //sync with user->alamat      
            $table->integer('kuota_peserta')->default(0); //0 berarti tidak ada kuota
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
        Schema::dropIfExists('profil_pendamping');
    }
}
