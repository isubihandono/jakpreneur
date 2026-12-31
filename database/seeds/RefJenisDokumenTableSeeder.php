<?php

use Illuminate\Database\Seeder;

class RefJenisDokumenTableSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
        

        // \DB::table('ref_jenis_dokumen')->delete();
    try {
      \DB::table('ref_jenis_dokumen')->insert(array(
        0 =>
          array(
          'id' => 1,
          'nama' => 'KTP',
          'multiple' => 0,
          'extension' => 'pdf,jpg,png',
          'max_size' => 1048576.0,
          'keterangan' => 'File Hasil Scan berupa foto (jpg/png) atau file PDF KTP maksimal 10 Mb',
          'active' => 1,
          'created_at' => '2018-12-04 19:41:24',
          'updated_at' => '2018-12-04 19:41:24',
        ),
        1 =>
          array(
          'id' => 2,
          'nama' => 'Kartu Keluarga',
          'multiple' => 0,
          'extension' => 'pdf,jpg,png',
          'max_size' => 1048576.0,
          'keterangan' => 'File Hasil Scan berupa foto (jpg/png) atau file PDF Dokumen Kartu Keluarga maksimal 10 Mb',
          'active' => 1,
          'created_at' => '2018-12-04 19:41:55',
          'updated_at' => '2018-12-04 19:41:55',
        ),
        2 =>
          array(
          'id' => 3,
          'nama' => 'Pas Foto',
          'multiple' => 0,
          'extension' => 'pdf,jpg,png',
          'max_size' => 1048576.0,
          'keterangan' => 'Pas Foto Peserta Terbaru format png/jpg maksimal 10Mb',
          'active' => 1,
          'created_at' => '2018-12-04 19:42:45',
          'updated_at' => '2018-12-04 19:42:45',
        ),
        3 =>
          array(
          'id' => 4,
          'nama' => 'Ijazah',
          'multiple' => 0,
          'extension' => 'pdf,jpg,png',
          'max_size' => 1048576.0,
          'keterangan' => 'File Hasil Scan berupa foto (jpg/png) atau file PDF Ijazah Pendidikan Terakhir maksimal 10 Mb',
          'active' => 1,
          'created_at' => '2018-12-04 19:43:12',
          'updated_at' => '2018-12-04 19:43:12',
        ),
      ));
    } catch (\Exception $ex) {
  //
    }

    $this->command->info('Jenis Dokumen Peserta data seeded');

  }
}