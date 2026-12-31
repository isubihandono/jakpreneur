<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddApprovalColumnToPelatihanPemberkasan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pelatihan_pemberkasan', function (Blueprint $table) {
          $table->renameColumn('catatan','catatan_verifikasi');
          $table->datetime('tgl_verifikasi')->nullable()->after('status');
          $table->text('catatan_validasi')->nullable()->after('status');
          $table->datetime('tgl_validasi')->nullable()->after('status');
          $table->integer('validator')->unsigned()->nullable()->after('status');
          $table->foreign('validator')->references('id')->on('users');
          $table->integer('verifikator')->unsigned()->nullable()->after('status');
          $table->foreign('verifikator')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pelatihan_pemberkasan', function (Blueprint $table) {
            //
        });
    }
}
