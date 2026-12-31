<?php

use Illuminate\Database\Seeder;

class RefPelatihanDokumenCeklisTableSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
        

        // \DB::table('ref_pelatihan_dokumen_ceklis')->delete();
    try {
      \DB::table('ref_pelatihan_dokumen_ceklis')->insert(array(
        0 =>
          array(
          'id' => 1,
          'pelatihan_dokumen_id' => 1,
          'nama_dokumen' => 'Asli KTP',
          'keterangan' => 'Harap Ditunjukkan',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 12:47:39',
          'updated_at' => '2018-11-26 12:47:39',
        ),
        1 =>
          array(
          'id' => 2,
          'pelatihan_dokumen_id' => 1,
          'nama_dokumen' => 'Scan KTP',
          'keterangan' => 'File Hasil Scan Diupload',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 12:47:39',
          'updated_at' => '2018-11-26 12:47:39',
        ),
        2 =>
          array(
          'id' => 3,
          'pelatihan_dokumen_id' => 1,
          'nama_dokumen' => 'Scan KK',
          'keterangan' => 'File Hasil Scan Diupload',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 12:47:39',
          'updated_at' => '2018-11-26 12:47:39',
        ),
        3 =>
          array(
          'id' => 4,
          'pelatihan_dokumen_id' => 1,
          'nama_dokumen' => 'Scan Ijazah',
          'keterangan' => 'File hasil Scan Diupload',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 12:47:39',
          'updated_at' => '2018-11-26 12:47:39',
        ),
        4 =>
          array(
          'id' => 5,
          'pelatihan_dokumen_id' => 1,
          'nama_dokumen' => 'Pas Foto',
          'keterangan' => 'Upload pas foto terbaru',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 12:47:39',
          'updated_at' => '2018-11-26 12:47:39',
        ),
        5 =>
          array(
          'id' => 6,
          'pelatihan_dokumen_id' => 2,
          'nama_dokumen' => 'Asli KTP',
          'keterangan' => 'Harap ditunjukkan',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 14:19:44',
          'updated_at' => '2018-11-26 14:19:44',
        ),
        6 =>
          array(
          'id' => 7,
          'pelatihan_dokumen_id' => 2,
          'nama_dokumen' => 'Asli KK',
          'keterangan' => 'Harap ditunjukkan',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 14:19:44',
          'updated_at' => '2018-11-26 14:19:44',
        ),
        7 =>
          array(
          'id' => 8,
          'pelatihan_dokumen_id' => 1,
          'nama_dokumen' => 'Asli KK',
          'keterangan' => 'Harap ditunjukkan',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 14:20:13',
          'updated_at' => '2018-11-26 14:20:13',
        ),
        8 =>
          array(
          'id' => 9,
          'pelatihan_dokumen_id' => 2,
          'nama_dokumen' => 'Asli Ijasah',
          'keterangan' => 'File scan diupload',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 14:21:12',
          'updated_at' => '2018-12-19 14:14:23',
        ),
        9 =>
          array(
          'id' => 10,
          'pelatihan_dokumen_id' => 2,
          'nama_dokumen' => 'Scan KK',
          'keterangan' => 'File scan diupload',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 14:21:12',
          'updated_at' => '2018-11-26 14:21:12',
        ),
        10 =>
          array(
          'id' => 11,
          'pelatihan_dokumen_id' => 2,
          'nama_dokumen' => 'Pas Foto',
          'keterangan' => 'File pas foto terbaru diupload',
          'wajib' => 1,
          'active' => 1,
          'created_at' => '2018-11-26 14:21:12',
          'updated_at' => '2018-11-26 14:21:12',
        ),
      ));
    } catch (\Exception $ex) {
  //;
    }

    $this->command->info('Dokumen Pelatihan Ceklis data seeded');

  }
}