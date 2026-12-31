<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSomeFieldOnPesertaEvents extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_events', function (Blueprint $table) {
        $table->integer('profil_usaha_id')->nullable();
        $table->boolean('is_validated')->nullable();
        $table->string('catatan_validasi')->nullable();
        $table->integer('validated_by')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('peserta_events', function (Blueprint $table) {
        $table->dropColumn('profil_usaha_id');
        $table->dropColumn('is_validated');
        $table->dropColumn('catatan_validasi');
        $table->dropColumn('validated_by');
      });
    }
}
