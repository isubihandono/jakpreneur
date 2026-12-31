<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilPesertasTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('profil_peserta', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('registrasi_id')->unsigned();
      $table->string('nik',24)->unique();
      $table->string('kk',24);
      $table->string('email')->nullable();  //sync with user->email
      $table->string('ponsel',32)->nullable(); //sync with user->ponsel
      $table->string('nama')->nullable(); //sync with user->name
      $table->string('alamat')->nullable(); //sync with user->alamat
      $table->string('jenis_kelamin',16)->nullable();
      $table->string('tempat_lahir',50)->nullable();
      $table->date('tgl_lahir')->nullable();
      $table->string('agama',24)->nullable();
      $table->string('status_kawin',16)->nullable();
      $table->string('status_keluarga',32)->nullable();
      $table->string('pendidikan')->nullable();
      $table->string('pekerjaan')->nullable();
      $table->string('kewarganegaraan',24)->default('wni');  //wni,wna
      $table->string('no_rt',5)->nullable();
      $table->string('no_rw',5)->nullable();
      $table->string('kelurahan',50)->nullable();
      $table->string('kecamatan',50)->nullable();
      $table->string('kabupaten',50)->nullable();
      $table->string('provinsi',50)->nullable();
      $table->string('kode_pos',6)->nullable();
      $table->boolean('domisili_ktp')->default(true); //alamat ktp sesuai domisili
      $table->string('domisili_alamat')->nullable();
      $table->string('domisili_rt',5)->nullable();
      $table->string('domisili_rw',5)->nullable();
      $table->string('domisili_kelurahan',50)->nullable();
      $table->string('domisili_kecamatan',50)->nullable();
      $table->string('domisili_kabupaten', 50)->nullable();
      $table->string('domisili_provinsi', 50)->nullable();
      $table->string('domisili_kodepos',6)->nullable();
      $table->boolean('filled')->default(false);  //true jika sudah diupdate oleh peserta saat pertama login
      $table->boolean('active')->default(true);
      $table->string('registered_by')->nullable(); //username yg mendaftarkan, null jika oleh sistem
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
    Schema::dropIfExists('profil_peserta');
  }
}
