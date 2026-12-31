<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJenisUsahaKbliTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jenis_usaha_kbli', function (Blueprint $table) {
            $table->increments('id');
            $table->string('kode_kategori', 20)->nullable();
            $table->text('kategori')->nullable();
            $table->text('jenis_usaha')->nullable();
            $table->text('rincian')->nullable();
            $table->string('kode_kbli', 20)->nullable();
            $table->string('tingkat_resiko', 20)->nullable();
            $table->string('perizinan_usaha', 20)->nullable();
            $table->text('keterangan')->nullable();
            $table->text('persyaratan')->nullable();
            $table->string('masa_berlaku',100)->nullable();
            $table->string('kewenangan',100)->nullable();
            $table->text('kewajiban')->nullable();
            $table->string('created_by',20)->nullable();
            $table->string('updated_by',20)->nullable();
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
        Schema::dropIfExists('jenis_usaha_kbli');
    }
}
