<?php

use Illuminate\Database\Seeder;

class RefTahapanTableSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
        

        // \DB::table('ref_tahapan')->delete();
    try {
      \DB::table('ref_tahapan')->insert(array(
        0 =>
          array(
          'id' => 1,
          'urutan' => 1,
          'nama' => 'PENDAFTARAN',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2018-11-26 11:44:30',
          'updated_at' => '2018-11-26 11:58:38',
        ),
        1 =>
          array(
          'id' => 2,
          'urutan' => 2,
          'nama' => 'PELATIHAN',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2018-11-26 11:58:21',
          'updated_at' => '2018-11-26 11:58:21',
        ),
        2 =>
          array(
          'id' => 6,
          'urutan' => 3,
          'nama' => 'PENDAMPINGAN',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2018-11-26 12:07:28',
          'updated_at' => '2018-11-26 12:07:28',
        ),
        3 =>
          array(
          'id' => 7,
          'urutan' => 4,
          'nama' => 'PERIJINAN',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2018-11-26 12:08:14',
          'updated_at' => '2018-11-26 12:08:14',
        ),
        4 =>
          array(
          'id' => 8,
          'urutan' => 5,
          'nama' => 'PEMASARAN',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2018-11-26 12:08:24',
          'updated_at' => '2018-11-26 12:08:24',
        ),
        5 =>
          array(
          'id' => 9,
          'urutan' => 6,
          'nama' => 'PELAPORAN KEUANGAN',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2018-11-26 12:08:33',
          'updated_at' => '2018-11-26 12:08:33',
        ),
        6 =>
          array(
          'id' => 10,
          'urutan' => 7,
          'nama' => 'PEMODALAN',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2018-11-26 12:08:38',
          'updated_at' => '2018-11-30 00:51:26',
        ),
      ));
    } catch (\Exception $ex) {
  //;
    }

    $this->command->info('Tahapan PKT data seeded');

  }
}