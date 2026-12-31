n<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJenisDokumensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_jenis_dokumen', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama')->unique();
            $table->boolean('multiple')->default(false);  //multiple upload
            $table->text('extension')->nullable();  //allowed extension
            $table->double('max_size')->default(10*1024);  //10MB file size
            $table->text('keterangan')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ref_jenis_dokumen');
    }
}
