<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersProfilUsahaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_profil_usaha', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('jenis_usaha', 255)->nullable();
            $table->string('status_badan_usaha', 255)->nullable();
            $table->string('nama_lengkap_perusahaan', 255)->nullable();
            $table->string('nama_komersil', 255)->nullable();
            $table->string('nib', 30)->nullable();
            $table->string('modal_usaha', 50)->nullable();
            $table->string('npwp', 50)->nullable();
            $table->date('mulai_beroperasi')->nullable();
            $table->string('tempat_usaha', 255)->nullable();
            $table->string('alamat_usaha', 255)->nullable();
            $table->string('provinsi', 255)->nullable();
            $table->string('kabupaten', 255)->nullable();
            $table->string('kecamatan', 255)->nullable();
            $table->string('kelurahan', 255)->nullable();
            $table->string('no_rt', 255)->nullable();
            $table->string('no_rw', 255)->nullable();
            $table->string('geotagging', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('ponsel', 255)->nullable();
            $table->string('website_utama', 255)->nullable();
            $table->string('alamat_rumah', 2)->nullable();
            $table->string('website', 255)->nullable();
            $table->integer('verifikasi');
            $table->string('omset', 255)->nullable();
            $table->integer('tenaga_kerja');
            $table->string('operasional_usaha', 255)->nullable();
            $table->string('note', 255)->nullable();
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
        Schema::dropIfExists('users_profil_usaha');
    }
}
