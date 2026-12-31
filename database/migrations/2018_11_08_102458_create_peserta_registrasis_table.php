<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaRegistrasisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_registrasi', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nik',24)->unique();
            $table->string('kk',24);
            $table->string('email')->nullable();
            $table->string('ponsel',32);
            $table->dateTime('tgl_validasi')->nullable();
            $table->text('respon_validasi')->nullable();  //rekaman hasil respon dari api call
            $table->string('status_validasi',16)->default('pending');  //pending:belum diproses, accept, reject
            $table->string('catatan_validasi')->nullable(); //catatan status validasi, terutama jika ditolak
            $table->string('validated_by')->nullable(); //username yg memvalidasi, null jika oleh sistem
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
        Schema::dropIfExists('peserta_registrasi');
    }
}
