<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldOnCmsElearningTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('cms_elearning', function (Blueprint $table) {
        $table->integer('type')->nullable()->comment('1:Video, 2:Dokumen/Materi');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('cms_elearning', function (Blueprint $table) {
        $table->dropColumn('type');
      });
    }
}
