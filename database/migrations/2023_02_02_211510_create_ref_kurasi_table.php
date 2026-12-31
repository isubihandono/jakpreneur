<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefKurasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('ref_kurasi', function (Blueprint $table) {
        $table->increments('id');
        $table->string('nama_kurasi')->nullable();
        $table->string('penyelenggara')->comment('penyelenggara dari ref_skpd');
        $table->text('deskripsi')->nullable();
        $table->integer('jenis_usaha_id')->nullable()->comment('id jenis_usaha dari ref_kriteria');
        $table->date('jadwal_pendaftaran_mulai')->nullable();
        $table->date('jadwal_pendaftaran_selesai')->nullable();
        $table->date('jadwal_pelaksanaan_mulai')->nullable();
        $table->date('jadwal_pelaksanaan_selesai')->nullable();
        $table->string('lokasi')->nullable();
        $table->string('penanggung_jawab')->nullable();
        $table->string('phone_penanggung_jawab', 32)->nullable();
        $table->integer('kasatpel_id')->nullable()->comment('id kasatpel dinas dari profil_kasatpel yang is_tugas = 1');
        $table->integer('pendamping_id')->nullable()->comment('id pendamping dinas dari profil_kasatpel yang is_tugas = 2');
        $table->string('created_by')->nullable()->comment('id profil_admin/admin skpd');
        $table->string('updated_by')->nullable()->comment('id profil_admin/admin skpd');
        $table->integer('jenis_kurasi')->default(1)->comment('1:Tertutup, 2:Terbuka');
        $table->boolean('active')->default(true);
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
        Schema::dropIfExists('ref_kurasi');
    }
}
