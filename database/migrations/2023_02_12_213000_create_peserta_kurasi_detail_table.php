<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePesertaKurasiDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peserta_kurasi_detail', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_kurasi_id')->unsigned()->comment('id peserta dari peserta_kurasi');
            $table->foreign('peserta_kurasi_id')->references('id')->on('peserta_kurasi')->onDelete('cascade');
            $table->integer('produk_id')->unsigned()->comment('id produk dari produk_usaha');
            $table->foreign('produk_id')->references('id')->on('produk_usaha')->onDelete('cascade');
            $table->string('kriteria_id')->nullable()->comment('kriteria kurasi yang dipilih');
            $table->integer('status_kurasi')->default(0)->comment('0: Belum Validasi, 1:Tervalidasi, 2:Ditolak', '3:Diteruskan, 4:Ditolak Teruskan, 5:Dikurasi');
            $table->datetime('tgl_validasi')->nullable();
            $table->integer('validated_by')->nullable()->comment('id kasatpel yg melakukan validasi dari profil_kasatpel');
            $table->text('catatan_validasi')->nullable();

            $table->datetime('tgl_diteruskan')->nullable();
            $table->integer('diteruskan_oleh')->nullable()->comment('id kasatpel/kasi dinas yg meneruskan dari profil_kasatpel');
            $table->text('catatan_diteruskan')->nullable();

            $table->integer('kualitas_produk')->nullable();
            $table->text('catatan_kualitas_produk')->nullable();
            $table->integer('rasa_produk')->nullable();
            $table->text('catatan_rasa_produk')->nullable();
            $table->string('kepemilikan_dapur')->nullable();
            $table->integer('penampilan_produk')->nullable();
            $table->text('catatan_penampilan_produk')->nullable();
            $table->integer('packaging')->nullable();
            $table->text('catatan_packaging')->nullable();
            $table->string('bahan_baku')->nullable();
            $table->string('ramah_lingkungan')->nullable();
            $table->string('konsep_produk')->nullable();
            $table->string('kontinuitas_produksi')->nullable();
            $table->string('memiliki_qris')->nullable();
            $table->string('legalitas_usaha')->nullable();
            $table->string('branding_storage_pemasaran')->nullable();
            $table->string('aktivitas_medsos')->nullable();
            $table->string('pernah_jumat_beli_lokal')->nullable();
            $table->string('acara_tersebut')->nullable();
            $table->string('catatan_khusus')->nullable();

            $table->datetime('tgl_kurasi')->nullable();
            $table->integer('dikurasi_oleh')->nullable()->comment('id kurator yg melakukan kurasi dari profil_kurator');

            $table->integer('created_by')->nullable()->comment('id pendamping yg membuat dari profil_pendamping');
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
        Schema::dropIfExists('peserta_kurasi_detail');
    }
}
