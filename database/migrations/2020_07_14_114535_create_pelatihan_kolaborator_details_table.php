<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePelatihanKolaboratorDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pelatihan_kolaborator_details', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('pelatihan_kolaborator_id')->unsigned();
          $table->foreign('pelatihan_kolaborator_id')->references('id')->on('ref_pelatihan_kolaborator')->onDelete('cascade');
          $table->string('id_pelatihan_ksbb');
          $table->string('code', 20);
          $table->integer('type');
          $table->text('wilayah');
          $table->text('location_detail');
          $table->string('package_category', 255);
          $table->text('package_content');
          $table->string('nama_penanggung_jawab', 25); //pic
          $table->string('email', 255);
          $table->string('phone', 15);
          $table->string('instance', 255);
          $table->string('mitra_kolaborator', 255); //pic2_name
          $table->string('pelaksanaan_pelatihan', 255);
          $table->string('url_address', 255);
          $table->integer('status')->comment('0 = Submitted, 1 = Reported, 2 = Finished, 3 = Invalid');
          $table->text('poster');
          $table->text('document');
          $table->dateTime('create_pelatihan_at');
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
        Schema::dropIfExists('pelatihan_kolaborator_details');
    }
}
