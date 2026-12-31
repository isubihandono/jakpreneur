<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaPelatihanWuibsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('peserta_pelatihan_wuib', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nik',24);
            $table->string('kk',24);
            $table->string('nib');
            $table->string('nama')->nullable();
            $table->string('ponsel',32)->nullable();
            $table->string('jenis_kelamin',16)->nullable();
            $table->string('tempat_lahir',50)->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->string('agama',24)->nullable();
            $table->string('status_kawin',16)->nullable();
            $table->string('status_keluarga',32)->nullable();
            $table->string('pendidikan')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('alamat')->nullable();
            $table->string('alamat_usaha')->nullable();
            $table->string('nama_usaha')->nullable();
            $table->string('jenis_usaha')->nullable();
            $table->string('skpd_pembina')->nullable();
            $table->integer('pelatihan_wuib_id')->unsigned();
            $table->foreign('pelatihan_wuib_id')->references('id')->on('ref_pelatihan_wuib')->onDelete('cascade');
            $table->integer('pelatihan_wuib_angkatan_id')->nullable();
            $table->foreign('pelatihan_wuib_angkatan_id')->references('id')->on('ref_pelatihan_wuib_angkatan')->onDelete('cascade');
            $table->boolean('terdaftar_pkt',1)->nullable(); //1 terdaftar, 0 tidak
            $table->boolean('is_validated')->nullable();
            $table->string('validated_by')->nullable();
            $table->integer('profil_usaha_id')->nullable();
            $table->boolean('ikut_pelatihan')->nullable();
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
        Schema::dropIfExists('peserta_pelatihan_wuib');
    }
}
