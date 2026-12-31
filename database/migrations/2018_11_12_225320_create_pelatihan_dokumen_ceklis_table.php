<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanDokumenCeklisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_pelatihan_dokumen_ceklis', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pelatihan_dokumen_id')->unsigned();
            $table->foreign('pelatihan_dokumen_id')->references('id')->on('ref_pelatihan_dokumen')->onDelete('cascade');
            $table->string('nama_dokumen');
            $table->text('keterangan')->nullable();
            $table->boolean('wajib')->default(true);  //true maka harus di ceklis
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
        Schema::dropIfExists('ref_pelatihan_dokumen_ceklis');
    }
}
