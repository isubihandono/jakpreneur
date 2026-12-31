<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefPelatihanDigitalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_pelatihan_digital', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_pelatihan');
            $table->date('tanggal_mulai_pendaftaran');
            $table->date('tanggal_selesai_pendaftaran');
            $table->string('penanggung_jawab');
            $table->string('ponsel_penanggung_jawab')->nullable();
            $table->string('kecamatan')->nullable();
            $table->text('pelatihan_link');
            $table->integer('active')->default(1);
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
        Schema::dropIfExists('pelatihan_digital');
    }
}
