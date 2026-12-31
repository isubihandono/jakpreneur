<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddUpdatedByTglValidasiIsValidatedValidatedByToPesertaIndikator extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('peserta_indikators', function (Blueprint $table) {
            $table->string('updated_by')->nullable();
            $table->dateTime('tgl_validasi')->nullable();
            $table->boolean('is_validated')->nullable();
            $table->string('validated_by')->nullable();
            $table->string('jenis_input')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('peserta_indikators', function (Blueprint $table) {
            //
        });
    }
}
