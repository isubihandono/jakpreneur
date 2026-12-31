<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSomeFieldOnKatalogUsahaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('katalog_usaha', function (Blueprint $table) {
        $table->string('published_by')->nullable();
        $table->text('publish_note')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('katalog_usaha', function (Blueprint $table) {
        $table->dropColumn('published_by');
        $table->dropColumn('publish_note');
      });
    }
}
