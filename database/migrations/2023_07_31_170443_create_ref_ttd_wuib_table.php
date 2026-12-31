<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTtdWuibTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_ttd_wuib', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('skpd_id');
            $table->string('kasudin_nrk');
            $table->string('kasudin_nama');
            $table->string('kasudin_jabatan')->nullable();
            $table->string('kasi_nrk');
            $table->string('kasi_nama');
            $table->string('kasi_jabatan')->nullable();
            $table->string('kode_skpd');
            $table->string('skpd_nama');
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
        Schema::dropIfExists('ref_ttd_wuib');
    }
}
