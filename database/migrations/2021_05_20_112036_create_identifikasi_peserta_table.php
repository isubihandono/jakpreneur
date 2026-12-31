<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIdentifikasiPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_identifikasi', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('peserta_id');
            $table->bigInteger('profil_usaha_id')->nullable();
            // bagian pangsa pasar
            $table->string('jk_pangsa_pasar')->nullable();
            $table->string('usia_pangsa_pasar')->nullable();
            $table->string('ekomoni_pangsa_pasar')->nullable();
            $table->string('izin_edar_produk')->nullable();
            $table->string('laporan_keuangan')->nullable();
            $table->string('laporan_keuangan_digunakan')->nullable();
            $table->string('regist_eorder')->nullable();
            $table->string('akun_eorder')->nullable();
            $table->string('join_kios')->nullable();
            $table->string('alamat_kios')->nullable();
            $table->string('fasilitas')->nullable();
            $table->string('detail_fasilitas')->nullable();
            $table->string('pemodalan')->nullable();
            $table->string('nama_pemodalan')->nullable();
            $table->bigInteger('jumlah_dana')->nullable();
            $table->string('platform_tambahan')->nullable();
            $table->string('peralatan_usaha')->nullable();
            // ------------------------
            // bagian kesimpulan
            $table->string('kesimpulan')->nullable()->comment('1 = Rekomendasi Perbaikan Produk, 2 = Rekomendasi Pengembangan Usaha');
            $table->string('rekomen_pelatihan')->nullable();
            $table->string('rekomen_perizinan')->nullable();
            $table->string('rekomen_pemasaran')->nullable()->comment('1 = online, 2 = offline, 3 = online dan offline');
            $table->string('pelaporan_keuangan')->nullable();
            $table->string('saran_pemodalan')->nullable();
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
        Schema::dropIfExists('identifikasi_peserta');
    }
}
