<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterPelatihanMundursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pelatihan_mundur', function (Blueprint $table) {
            $table->renameColumn('tanggal1a', 'pemberkasan_mulai');
            $table->renameColumn('tanggal2a', 'pemberkasan_selesai');

            $table->renameColumn('tanggal1', 'pemberkasan_mulai_new');
            $table->renameColumn('tanggal2', 'pemberkasan_selesai_new');
            // old
            $table->date('pelatihan_mulai')->nullable();
            $table->date('pelatihan_selesai')->nullable();
            // new
            $table->date('pelatihan_mulai_new')->nullable();
            $table->date('pelatihan_selesai_new')->nullable();

            //remove foreign
            $table->dropForeign('pelatihan_mundur_jenis_tanggal_foreign');
            // $table->integer('jenis_tanggal')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
