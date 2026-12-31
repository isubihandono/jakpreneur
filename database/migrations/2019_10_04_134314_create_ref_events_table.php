<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_events', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_event')->nullable();
            $table->string('nama_penyelenggara')->nullable();
            $table->date('jadwal_pelaksanaan_mulai')->nullable();
            $table->date('jadwal_pelaksanaan_selesai')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('pembiayaan')->nullable();
            $table->string('penanggung_jawab')->nullable();
            $table->string('phone_penanggung_jawab', 32)->nullable();
            $table->integer('jumlah_tenan')->nullable();
            $table->integer('jumlah_pengunjung')->nullable();
            $table->integer('omset_per_event')->nullable();
            $table->integer('jumlah_transaksi')->nullable();
            $table->string('coverage_media')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active')->default(true);
            $table->boolean('is_validated')->nullable();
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
        Schema::dropIfExists('ref_events');
    }
}
