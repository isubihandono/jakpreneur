<?php

use Illuminate\Database\Seeder;

class RefKelompokSasaranTahapanTableSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
        

        // \DB::table('ref_kelompok_sasaran_tahapan')->delete();
    try {
      \DB::table('ref_kelompok_sasaran_tahapan')->insert(array(
        0 =>
          array(
          'id' => 1,
          'kelompok_sasaran_id' => 1,
          'tahapan_id' => 1,
          'created_at' => null,
          'updated_at' => null,
        ),
        1 =>
          array(
          'id' => 2,
          'kelompok_sasaran_id' => 1,
          'tahapan_id' => 2,
          'created_at' => null,
          'updated_at' => null,
        ),
        2 =>
          array(
          'id' => 3,
          'kelompok_sasaran_id' => 2,
          'tahapan_id' => 1,
          'created_at' => null,
          'updated_at' => null,
        ),
        3 =>
          array(
          'id' => 4,
          'kelompok_sasaran_id' => 2,
          'tahapan_id' => 2,
          'created_at' => null,
          'updated_at' => null,
        ),
        4 =>
          array(
          'id' => 5,
          'kelompok_sasaran_id' => 2,
          'tahapan_id' => 6,
          'created_at' => null,
          'updated_at' => null,
        ),
        5 =>
          array(
          'id' => 6,
          'kelompok_sasaran_id' => 2,
          'tahapan_id' => 7,
          'created_at' => null,
          'updated_at' => null,
        ),
        6 =>
          array(
          'id' => 7,
          'kelompok_sasaran_id' => 2,
          'tahapan_id' => 8,
          'created_at' => null,
          'updated_at' => null,
        ),
        7 =>
          array(
          'id' => 8,
          'kelompok_sasaran_id' => 2,
          'tahapan_id' => 9,
          'created_at' => null,
          'updated_at' => null,
        ),
        8 =>
          array(
          'id' => 9,
          'kelompok_sasaran_id' => 2,
          'tahapan_id' => 10,
          'created_at' => null,
          'updated_at' => null,
        ),
        9 =>
          array(
          'id' => 10,
          'kelompok_sasaran_id' => 3,
          'tahapan_id' => 1,
          'created_at' => null,
          'updated_at' => null,
        ),
        10 =>
          array(
          'id' => 11,
          'kelompok_sasaran_id' => 3,
          'tahapan_id' => 2,
          'created_at' => null,
          'updated_at' => null,
        ),
        11 =>
          array(
          'id' => 12,
          'kelompok_sasaran_id' => 3,
          'tahapan_id' => 6,
          'created_at' => null,
          'updated_at' => null,
        ),
        12 =>
          array(
          'id' => 13,
          'kelompok_sasaran_id' => 3,
          'tahapan_id' => 7,
          'created_at' => null,
          'updated_at' => null,
        ),
        13 =>
          array(
          'id' => 14,
          'kelompok_sasaran_id' => 3,
          'tahapan_id' => 8,
          'created_at' => null,
          'updated_at' => null,
        ),
        14 =>
          array(
          'id' => 15,
          'kelompok_sasaran_id' => 3,
          'tahapan_id' => 9,
          'created_at' => null,
          'updated_at' => null,
        ),
        15 =>
          array(
          'id' => 16,
          'kelompok_sasaran_id' => 3,
          'tahapan_id' => 10,
          'created_at' => null,
          'updated_at' => null,
        ),
      ));
    } catch (\Exception $ex) {
  //;
    }

    $this->command->info('Kelompok Sasaran data seeded');

  }
}