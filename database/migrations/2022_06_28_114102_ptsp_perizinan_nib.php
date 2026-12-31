<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class PtspPerizinanNib extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ptsp_perizinan_nib', function (Blueprint $table) {
          $table->increments('id');
          $table->string('nik', 255);
          $table->string('id_proyek', 255);
          $table->string('tahun');
          $table->string('nib', 255);
          $table->string('npwp_perusahaan', 255)->nullable();
          $table->string('nama_perusahaan', 255);
          $table->string('uraian_status');
          $table->string('uraian_jenis_perusahaan');
          $table->string('uraian_resiko_proyek');
          $table->string('uraian_skala_usaha');
          $table->string('alamat_usaha', 4000);
          $table->string('kota');
          $table->string('kecamatan_usaha');
          $table->string('kelurahan_usaha');
          $table->string('longitude', 255)->nullable();
          $table->string('latitude', 255)->nullable();
          $table->string('kbli');
          $table->string('judul_kbli');
          $table->string('kl_sektor_pembina');
          $table->string('nama_user');
          $table->string('email', 255);
          $table->string('nomor_telp', 15)->nullable();
          $table->string('jumlah_investasi', 255)->nullable();
          $table->string('mesin_peralatan', 255)->nullable();
          $table->string('mesin_peralatan_impor', 255)->nullable();
          $table->string('pembelian_pematangan_tanah', 255)->nullable();
          $table->string('bangunan_gedung', 255)->nullable();
          $table->string('modal_kerja', 255)->nullable();
          $table->string('lain_lain', 255)->nullable();
          $table->string('tki');
          $table->string('status');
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
      Schema::dropIfExists('ptsp_perizinan_nib');
    }
}
