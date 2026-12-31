<?php

use Illuminate\Database\Seeder;

class RefKelompokSasaranTableSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
        

        // \DB::table('ref_kelompok_sasaran')->delete();
    try {
      \DB::table('ref_kelompok_sasaran')->insert(array(
        0 =>
          array(
          'id' => 1,
          'nama' => 'Pencari Kerja',
          'keterangan' => 'Diperuntukkan bagi orang perseorangan atau kelompok orang yang membutuhkan dan/atau belum mendapatkan pekerjaan',
          'active' => 1,
          'jenis_profil' => 'ProfilMencariKerja',
          'created_at' => '2018-11-26 12:04:37',
          'updated_at' => '2019-01-08 21:03:36',
          'verifikator' => 'kasatpel',
          'pelatihan_dokumen_id' => 1,
        ),
        1 =>
          array(
          'id' => 2,
          'nama' => 'Wirausaha Pemula',
          'keterangan' => 'Diperuntukkan bagi orang perseorangan atau kelompok orang yang  ingin memulai usaha melalui UEP (ekonomi produktif) dan KUBE',
          'active' => 1,
          'jenis_profil' => 'ProfilMulaiUsaha',
          'created_at' => '2018-11-26 12:10:56',
          'updated_at' => '2019-01-08 21:26:56',
          'verifikator' => 'pendamping',
          'pelatihan_dokumen_id' => 2,
        ),
        2 =>
          array(
          'id' => 3,
          'nama' => 'Wirausaha Naik Kelas',
          'keterangan' => 'Wirausaha yang ingin meningkatkan skala usahanya',
          'active' => 0,
          'jenis_profil' => 'ProfilMeningkatkanUsaha',
          'created_at' => '2018-11-26 12:11:27',
          'updated_at' => '2018-11-30 01:30:31',
          'verifikator' => 'pendamping',
          'pelatihan_dokumen_id' => 2,
        ),
      ));
    } catch (\Exception $ex) {
  //;
    }

    $this->command->info('Kelompok Sasaran data seeded');

  }
}