<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventPesertaIndikatorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_peserta_indikators', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('peserta_event_id')->unsigned();
            $table->foreign('peserta_event_id')->references('id')->on('peserta_events')->onDelete('cascade');
            $table->integer('omset')->nullable();
            $table->integer('jumlah_transaksi')->nullable();
            $table->boolean('is_validated')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('event_peserta_indikators');
    }
}
