<?php

use Illuminate\Database\Seeder;

class RefTahapanSeleksiTableSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
    try {
      \DB::table('ref_tahapan_seleksi')->insert(array(
        0 =>
          array(
          'id' => 1,
          'urutan' => 1,
          'nama' => 'Pendaftaran',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2019-08-25 11:44:30',
          'updated_at' => '2019-08-25 11:58:38',
        ),
        1 =>
          array(
          'id' => 2,
          'urutan' => 2,
          'nama' => 'Verifikasi Berkas & Wawancara',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2019-08-25 11:58:21',
          'updated_at' => '2019-08-25 11:58:21',
        ),
        2 =>
          array(
          'id' => 3,
          'urutan' => 3,
          'nama' => 'Uji Kompetensi',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2019-08-25 12:07:28',
          'updated_at' => '2019-08-25 12:07:28',
        ),
        3 =>
          array(
          'id' => 4,
          'urutan' => 4,
          'nama' => 'Kelulusan',
          'keterangan' => null,
          'active' => 1,
          'created_at' => '2019-08-25 12:08:14',
          'updated_at' => '2019-08-25 12:08:14',
        ),
      ));
    } catch (\Exception $ex) {
  //;
    }

    $this->command->info('Tahapan Seleksi data seeded');

  }
}
