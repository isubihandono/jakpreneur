<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCmsTestimonial extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('cms_testimonial', function (Blueprint $table) {
        $table->increments('id');
        $table->string('title')->nullable();
        $table->text('desc')->nullable();
        $table->string('nama_peserta');
        $table->string('nama_usaha');
        $table->string('order');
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
      Schema::dropIfExists('cms_testimonial');
    }
}
