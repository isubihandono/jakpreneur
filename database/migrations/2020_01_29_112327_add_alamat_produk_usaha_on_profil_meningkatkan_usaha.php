<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAlamatProdukUsahaOnProfilMeningkatkanUsaha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profil_meningkatkan_usaha', function (Blueprint $table) {
            $table->char('alamat_provinsi',2)->nullable();
            $table->char('alamat_kabupaten',4)->nullable();
            $table->char('alamat_kecamatan',7)->nullable();
            $table->char('alamat_kelurahan',10)->nullable();
            $table->char('alamat_kodepos',5)->nullable();
            $table->string('produk_usaha')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profil_meningkatkan_usaha', function (Blueprint $table) {
            //
        });
    }
}
