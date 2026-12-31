<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_events', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nik',24);
            $table->string('nama')->nullable();
            $table->string('ponsel',32)->nullable();
            $table->string('jenis_kelamin',16)->nullable();
            $table->string('tempat_lahir',50)->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->string('agama',24)->nullable();
            $table->string('status_kawin',16)->nullable();
            $table->string('status_keluarga',32)->nullable();
            $table->string('pendidikan')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('alamat')->nullable();
            $table->string('alamat_usaha')->nullable();
            $table->string('nama_usaha')->nullable();
            $table->string('jenis_usaha')->nullable();
            $table->string('skpd_pembina')->nullable();
            $table->integer('event_id')->unsigned();
            $table->foreign('event_id')->references('id')->on('ref_events')->onDelete('cascade');
            $table->boolean('terdaftar_pkt',1)->nullable(); //1 terdaftar, 0 tidak
            $table->string('created_by')->nullable();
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
        Schema::dropIfExists('peserta_events');
    }
}
