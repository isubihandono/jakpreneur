<?php

use Illuminate\Database\Seeder;

class RefPelatihanDokumenTableSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
        

        // \DB::table('ref_pelatihan_dokumen')->delete();
    try {
      \DB::table('ref_pelatihan_dokumen')->insert(array(
        0 =>
          array(
          'id' => 1,
          'nama' => 'Verifikasi Peserta Kejuruan',
          'keterangan' => 'Berkas yang dibutuhkan untuk verifikasi data peserta kelompok sasaran Pencari Kerja',
          'active' => 1,
          'created_at' => '2018-11-26 12:47:39',
          'updated_at' => '2018-11-30 16:55:50',
        ),
        1 =>
          array(
          'id' => 2,
          'nama' => 'Verifikasi Peserta Wirausaha',
          'keterangan' => 'Verifikasi data peserta kelompok Wirausaha',
          'active' => 1,
          'created_at' => '2018-11-26 14:19:43',
          'updated_at' => '2018-11-30 16:55:49',
        ),
      ));
    } catch (\Exception $ex) {
  //;
    }

    $this->command->info('Dokumen Pelatihan data seeded');

  }
}