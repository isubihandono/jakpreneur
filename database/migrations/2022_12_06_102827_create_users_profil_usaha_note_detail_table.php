<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersProfilUsahaNoteDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_profil_usaha_note_detail', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('users_profil_usaha_note_id')->unsigned()->nullable();
            // $table->foreign('users_profil_usaha_note_id')->references('id')->on('users_profil_usaha_note')->onDelete('cascade');
            $table->string('field_name', 100)->nullable();
            $table->string('class', 100)->nullable();
            $table->enum('verifikasi', [0, 1, 2, 3])->default(0)->comment('0: belum diverifikasi, 1: sudah diverifikasi, 2: ditolak, 3 : ajukan perbaikan');
            $table->text('note')->nullable();
            $table->char('is_peserta', 1)->nullable()->default(0)->comment('0: bukan pemohon, 1: pemohon');
            $table->integer('created_by')->unsigned()->nullable();
            $table->integer('updated_by')->unsigned()->nullable();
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
        Schema::dropIfExists('users_profil_usaha_note_detail');
    }
}
