<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldCmsTestimonialTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('cms_testimonial', function (Blueprint $table) {
        $table->integer('peserta_id')->nullable()->comment('id dari profil_peserta jakpreneur');
        $table->boolean('validated')->default(false)->comment('status validasi');
        $table->string('created_by')->nullable()->comment('dibuat oleh');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('cms_testimonial', function (Blueprint $table) {
        $table->dropColumn('peserta_id');
        $table->dropColumn('validated');
        $table->dropColumn('created_by');
      });
    }
}
