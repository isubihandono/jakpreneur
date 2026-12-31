<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanPemberkasansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      //tambahkan media untuk upload dokumen pemberkasan
        Schema::create('pelatihan_pemberkasan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_pelatihan_id')->unsigned();
            $table->foreign('peserta_pelatihan_id')->references('id')->on('peserta_pelatihan')->onDelete('cascade');
            $table->integer('pelatihan_dokumen_id')->unsigned();
            $table->foreign('pelatihan_dokumen_id')->references('id')->on('ref_pelatihan_dokumen');
            $table->string('status')->default('menunggu');  //tervalidasi, perbaikan, menunggu: belum di validasi oleh peserta pendamping utk jenis pelatihan wirausaha, oleh kasatpel untuk non wirausaha
            $table->text('catatan')->nullable();  //catatan validasi
            $table->timestamps();

            $table->unique(['peserta_pelatihan_id','pelatihan_dokumen_id'],'idx_pp_p_pd');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pelatihan_pemberkasan');
    }
}
