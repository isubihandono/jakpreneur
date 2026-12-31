<?php

use Doctrine\DBAL\Types\FloatType;
use Doctrine\DBAL\Types\Type;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFieldOnPesertaPemodalanIntegrasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('peserta_pemodalan_integrasi', function (Blueprint $table) {
          if (!Type::hasType('double')) {
            Type::addType('double', FloatType::class);
          }
          $table->double('nominal_approval')->nullable()->change();
          $table->integer('tenor_approval')->nullable()->change();
          $table->dateTime('tanggal_pencairan')->nullable()->change();
          $table->string('jenis_pemodalan')->nullable()->change();
          $table->string('remarks')->nullable()->change();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
