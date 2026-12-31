<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPesertaKelompokSasaranOnPendampingPeserta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pendamping_peserta', function (Blueprint $table) {
          $table->integer('peserta_kelompok_sasaran_id')->unsigned();
          $table->foreign('peserta_kelompok_sasaran_id')->references('id')->on('peserta_kelompok_sasaran')->onDelete('cascade');
          
          $table->unique(['peserta_kelompok_sasaran_id','pendamping_id'],'idx_pks_p_pi');
          $table->unique(['peserta_kelompok_sasaran_id','kasatpel_id'],'idx_pks_k_ki');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pendamping_peserta', function (Blueprint $table) {
            //
        });
    }
}
