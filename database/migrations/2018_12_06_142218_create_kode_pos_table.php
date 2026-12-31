<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKodePosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_kode_pos', function (Blueprint $table) {
            $table->increments('id');
            $table->char('id_kel',5);
            $table->string('nama_kel');
            $table->char('id_prov',2);
            $table->char('id_kota',2);
            $table->char('id_kec',2);
            $table->char('kode_pos',5);
            $table->timestamps();

            $table->unique(['id_prov','id_kota','id_kec','id_kel','kode_pos'],'idx_pkkkkp');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ref_kode_pos');
    }
}
