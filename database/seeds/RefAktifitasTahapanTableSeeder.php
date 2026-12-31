<?php

use Illuminate\Database\Seeder;

class RefAktifitasTahapanTableSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
        

        // \DB::table('ref_aktifitas_tahapan')->delete();
    try {
      \DB::table('ref_aktifitas_tahapan')->insert(array(
        0 =>
          array(
          'id' => 1,
          'tahapan_id' => 6,
          'urutan' => 5,
          'nama' => 'Pembuatan Kartu Nama',
          'keterangan' => 'Pembuatan Kartu Nama yang menjelaskan data dan profil usaha peserta',
          'active' => 1,
          'created_at' => '2018-11-26 12:19:56',
          'updated_at' => '2018-12-04 19:08:55',
        ),
        1 =>
          array(
          'id' => 2,
          'tahapan_id' => 6,
          'urutan' => 6,
          'nama' => 'Pembuatan Brosur',
          'keterangan' => 'Pembuatan brosur pemasaran produk usaha peserta sebagai bahan untuk pembuatan katalog',
          'active' => 1,
          'created_at' => '2018-11-26 12:20:50',
          'updated_at' => '2018-12-04 19:09:06',
        ),
        2 =>
          array(
          'id' => 3,
          'tahapan_id' => 6,
          'urutan' => 7,
          'nama' => 'Penyiapan Katalog Produk',
          'keterangan' => 'Upload Katalog Produk ke PKT',
          'active' => 1,
          'created_at' => '2018-11-26 12:21:27',
          'updated_at' => '2018-12-04 19:16:25',
        ),
        3 =>
          array(
          'id' => 7,
          'tahapan_id' => 2,
          'urutan' => 2,
          'nama' => 'Hadir sesuai Jadwal',
          'keterangan' => 'Peserta memenuhi standar kehadiran pelatihan',
          'active' => 1,
          'created_at' => '2018-12-04 19:03:39',
          'updated_at' => '2018-12-04 19:06:51',
        ),
        4 =>
          array(
          'id' => 8,
          'tahapan_id' => 2,
          'urutan' => 3,
          'nama' => 'Berpartisipasi Optimal',
          'keterangan' => 'Peserta menunjukan partisipasi yang baik selama proses pelatihan berlangsung',
          'active' => 1,
          'created_at' => '2018-12-04 19:04:45',
          'updated_at' => '2018-12-04 19:07:20',
        ),
        5 =>
          array(
          'id' => 9,
          'tahapan_id' => 2,
          'urutan' => 1,
          'nama' => 'Verifikasi Berkas Peserta',
          'keterangan' => 'Peserta lolos verifikasi berkas yang dilakukan oleh pendamping/kasatpel',
          'active' => 1,
          'created_at' => '2018-12-04 19:06:38',
          'updated_at' => '2018-12-13 16:03:14',
        ),
        6 =>
          array(
          'id' => 10,
          'tahapan_id' => 6,
          'urutan' => 4,
          'nama' => 'Mengikuti Kegiatan Pemdampingan',
          'keterangan' => 'Peserta mengikuti pertemuan/kegiatan yang dilakukan bersama Pendamping',
          'active' => 1,
          'created_at' => '2018-12-04 19:08:30',
          'updated_at' => '2018-12-04 19:08:30',
        ),
        7 =>
          array(
          'id' => 11,
          'tahapan_id' => 7,
          'urutan' => 8,
          'nama' => 'Pendaftaran Ijin Usaha',
          'keterangan' => 'Peserta mendaftarkan perijinan atas usaha yang dilakukan',
          'active' => 1,
          'created_at' => '2018-12-04 19:11:11',
          'updated_at' => '2018-12-04 19:11:11',
        ),
        8 =>
          array(
          'id' => 12,
          'tahapan_id' => 8,
          'urutan' => 9,
          'nama' => 'Mengupload Produk di Katalog',
          'keterangan' => 'Peserta secara proaktif mengupload produk usahanya di katalog PKT',
          'active' => 1,
          'created_at' => '2018-12-04 19:14:15',
          'updated_at' => '2018-12-04 19:14:15',
        ),
        9 =>
          array(
          'id' => 13,
          'tahapan_id' => 8,
          'urutan' => 10,
          'nama' => 'Melaporkan Kegiatan Pemasaran',
          'keterangan' => 'Peserta menginput kegiatan pemasaran yang dilakukan atau even pemasaran yang telah diikuti',
          'active' => 1,
          'created_at' => '2018-12-04 19:17:40',
          'updated_at' => '2018-12-04 19:17:40',
        ),
        10 =>
          array(
          'id' => 14,
          'tahapan_id' => 9,
          'urutan' => 11,
          'nama' => 'Menginput Laporan Keuangan',
          'keterangan' => 'Peserta menginput laporan keuangan sederhana di aplikasi PKT',
          'active' => 1,
          'created_at' => '2018-12-04 19:18:27',
          'updated_at' => '2018-12-04 19:18:27',
        ),
        11 =>
          array(
          'id' => 15,
          'tahapan_id' => 9,
          'urutan' => 12,
          'nama' => 'Pengurusan Sertifikat Program PKT',
          'keterangan' => 'Peserta mengurus sertifkat Program PKT sebagai salah satu syarat untuk mendapatkan pemodalan',
          'active' => 1,
          'created_at' => '2018-12-04 19:19:39',
          'updated_at' => '2018-12-04 19:19:39',
        ),
        12 =>
          array(
          'id' => 16,
          'tahapan_id' => 10,
          'urutan' => 13,
          'nama' => 'Pengajuan Pemodalan',
          'keterangan' => 'Peserta mengajukan pemodalan usaha',
          'active' => 1,
          'created_at' => '2018-12-04 19:20:51',
          'updated_at' => '2018-12-04 19:20:51',
        ),
      ));
    } catch (\Exception $ex) {
  //
    }

    $this->command->info('Aktifitas Tahapan data seeded');

  }
}