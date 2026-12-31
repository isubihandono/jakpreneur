<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class PesertaPencariKerjaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_pencari_kerja', function (Blueprint $table) {
          $table->increments('id');
          $table->string('nik', 24)->unique();
          $table->string('kk', 24);
          $table->string('nama')->nullable(); //sync with user->name
          $table->string('email');  //sync with user->email
          $table->string('ponsel', 32)->nullable(); //sync with user->ponsel
          $table->string('alamat')->nullable(); //sync with user->alamat
          $table->string('jenis_kelamin', 16)->nullable();
          $table->string('tempat_lahir', 50)->nullable();
          $table->date('tgl_lahir')->nullable();
          $table->string('agama', 24)->nullable();
          $table->string('status_kawin', 16)->nullable();
          $table->string('status_keluarga', 32)->nullable();
          $table->string('pendidikan')->nullable();
          $table->string('kewarganegaraan', 24)->default('wni');  //wni,wna
          $table->string('no_rt', 5)->nullable();
          $table->string('no_rw', 5)->nullable();
          $table->string('kelurahan', 50)->nullable();
          $table->string('kecamatan', 50)->nullable();
          $table->string('kabupaten', 50)->nullable();
          $table->string('provinsi', 50)->nullable();
          $table->boolean('domisili_ktp')->default(true); //alamat ktp sesuai domisili
          $table->string('domisili_alamat')->nullable();
          $table->string('domisili_rt', 5)->nullable();
          $table->string('domisili_rw', 5)->nullable();
          $table->string('domisili_kelurahan', 50)->nullable();
          $table->string('domisili_kecamatan', 50)->nullable();
          $table->string('domisili_kabupaten', 50)->nullable();
          $table->string('domisili_provinsi', 50)->nullable();
          $table->string('domisili_kodepos', 6)->nullable();
          $table->string('kode_pos', 6)->nullable();
          $table->string('kode_skpd')->nullable();
          $table->foreign('kode_skpd')->references('kode')->on('ref_skpd');
          $table->integer('jenis_usaha_id')->unsigned()->nullable();
          $table->foreign('jenis_usaha_id')->references('id')->on('ref_jenis_usaha');
          $table->integer('kelompok_sasaran_id')->unsigned()->nullable();
          $table->foreign('kelompok_sasaran_id')->references('id')->on('ref_kelompok_sasaran');
          $table->integer('urutan_tahapan')->nullable();
          $table->foreign('urutan_tahapan')->references('urutan')->on('ref_tahapan');
          $table->integer('pelatihan_id')->nullable();
          $table->integer('pelatihan_angkatan_id')->nullable();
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
      Schema::dropIfExists('peserta_pencari_kerja');
    }
}
