<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddKasatpelIdOnProfilPendamping extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profil_pendamping', function (Blueprint $table) {
            $table->integer('kasatpel_id')->unsigned()->nullable(); //kasatpel
            $table->foreign('kasatpel_id')->references('id')->on('profil_kasatpel');      
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profil_pendamping', function (Blueprint $table) {
            //
        });
    }
}
