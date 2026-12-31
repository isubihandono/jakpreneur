<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePendampingDokumenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pendamping_dokumen', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pendamping_id')->unsigned();
            $table->foreign('pendamping_id')->references('id')->on('profil_pendamping')->onDelete('cascade');
            $table->integer('jenis_dokumen_id')->unsigned();
            $table->foreign('jenis_dokumen_id')->references('id')->on('ref_jenis_dokumen');
            $table->string('nama')->nullable(); //title dokumen, bisa diisi dengan nama file jika tidak diisi
            $table->text('keterangan')->nullable();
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
        Schema::dropIfExists('pendamping_dokumen');
    }
}
