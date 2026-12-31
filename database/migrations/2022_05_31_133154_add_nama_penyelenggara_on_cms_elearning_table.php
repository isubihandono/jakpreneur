<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNamaPenyelenggaraOnCmsElearningTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('cms_elearning', function (Blueprint $table) {
            $table->string('nama_penyelenggara')->nullable();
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
        Schema::table('cms_elearning', function (Blueprint $table) {
            $table->dropColumn('nama_penyelenggara');
          });
        }
}
