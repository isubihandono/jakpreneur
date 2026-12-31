<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeFieldToNullabaleOnPelatihanKolaboratorDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pelatihan_kolaborator_details', function (Blueprint $table) {
          $table->string('id_pelatihan_ksbb')->nullable()->change();
          $table->string('code', 20)->nullable()->change();
          $table->integer('type')->nullable()->change();
          $table->text('wilayah')->nullable()->change();
          $table->text('location_detail')->nullable()->change();
          $table->string('package_category', 255)->nullable()->change();
          $table->text('package_content')->nullable()->change();
          $table->string('nama_penanggung_jawab', 25)->nullable()->change(); //pic
          $table->string('email', 255)->nullable()->change();
          $table->string('phone', 15)->nullable()->change();
          $table->string('instance', 255)->nullable()->change();
          $table->string('mitra_kolaborator', 255)->nullable()->change(); //pic2_name
          $table->string('pelaksanaan_pelatihan', 255)->nullable()->change();
          $table->string('url_address', 255)->nullable()->change();
          $table->integer('status')->comment('0 = Submitted, 1 = Reported, 2 = Finished, 3 = Invalid')->nullable()->change();
          $table->text('poster')->nullable()->change();
          $table->text('document')->nullable()->change();
          $table->dateTime('create_pelatihan_at')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pelatihan_kolaborator_details', function (Blueprint $table) {
            //
        });
    }
}
