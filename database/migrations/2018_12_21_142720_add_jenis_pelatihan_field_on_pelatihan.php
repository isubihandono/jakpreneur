<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddJenisPelatihanFieldOnPelatihan extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('ref_pelatihan', function (Blueprint $table) {
      $table->integer('skpd_id')->unsigned()->default(1005); //skpd penanggungjawab defaultny 11701000 DINAS KOPERASI UMKM
      $table->foreign('skpd_id')->references('id')->on('ref_skpd');
      $table->string('validator')->default('pendamping'); //yg memvalidasi berkas pendaftaran pelatihan: kasatpel, pendamping
      // $table->dropColumn(['jenis_pelatihan_id']); //kolom ini sudah tidak digunakan lagi
      $table->integer('jenis_pelatihan_id')->unsigned()->nullable()->change();  //jenis pelatihan tidak harus diisi
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('ref_pelatihan', function (Blueprint $table) {
            //
    });
  }
}
