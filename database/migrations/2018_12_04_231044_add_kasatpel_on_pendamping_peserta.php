<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddKasatpelOnPendampingPeserta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pendamping_peserta', function (Blueprint $table) {
          $table->integer('kasatpel_id')->unsigned()->nullable(); //kasatpel
          $table->foreign('kasatpel_id')->references('id')->on('profil_kasatpel');
          $table->integer('kasatpel_pengganti_id')->unsigned()->nullable(); //kasatpel pengganti, jika isi berarti kasatpel_id adalah kasatpel pengganti sementara

          $table->unique(['peserta_id','kasatpel_id'],'idx_ppi_k_pi');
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
