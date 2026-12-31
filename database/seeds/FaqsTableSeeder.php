<?php

use Illuminate\Database\Seeder;

class FaqsTableSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
        

        // \DB::table('faqs')->delete();
    try {
      \DB::table('faqs')->insert(array(
        0 =>
          array(
          'id' => 1,
          'question' => '1. Apa Arti Pengembangan Kewirausahaan Terpadu (PKT) ?',
          'answer' => '<p>Pengembangan Kewirausahaan Terpadu (PKT), adalah rangkaian kegiatan yang dilakukan oleh Pemprov DKI Jakarta bekerjasama dengan swasta dan komunitas di dalam mengembangkan potensi keterampilan dan kemandirian berusaha masyarakat DKI Jakarta sehingga dapat mengurangi tingkat pengangguran, meningkatkan kesejahteraan dan kemakmuran rakyat melalui penyediaan fasilitas kewirausahaan, peningkatan kapasitas wirausaha, penguatan kelembagaan dan monitoring serta evaluasi.</p>',
          'urutan' => 1,
          'active' => 1,
          'created_at' => '2018-11-12 13:18:11',
          'updated_at' => '2018-12-04 10:18:47',
        ),
        1 =>
          array(
          'id' => 2,
          'question' => '2. Siapa saja yang berhak mengikuti PKT Pemprov DKI Jakarta ?',
          'answer' => '<p>Warga Pemprov DKI Jakarta yang dibuktikan dengan KTP DKI Jakarta baik orang perseorangan atau kelompok orang yang telah terseleksi dan memenuhi persyaratan yang diatur dalam pergub untuk mengikuti program PKT.</p>',
          'urutan' => 2,
          'active' => 1,
          'created_at' => '2018-11-12 13:24:26',
          'updated_at' => '2018-12-04 10:18:00',
        ),
        2 =>
          array(
          'id' => 3,
          'question' => '3. Apa yang ditawarkan kepada masyarakat dalam program PKT Pemprov DKI Jakarta?',
          'answer' => '<p>1) Mendapatkan Pekerjaan<br>2) Memulai usaha<br>3) Meningkatkan usaha</p>',
          'urutan' => 3,
          'active' => 1,
          'created_at' => '2018-11-12 13:36:43',
          'updated_at' => '2018-12-04 10:18:00',
        ),
        3 =>
          array(
          'id' => 4,
          'question' => '4. Bagaimana Tahapan untuk menjadi Wirausaha dan dibina oleh Pemprov DKI Jakarta ?',
          'answer' => '<p>1) Pendaftaran<br>2) Pelatihan<br>3) Pendampingan Usaha<br>4) Perizinan<br>5) Pemasaran<br>6) Pelaporan Keuangan<br>7) Fasilitasi Permodalan</p>',
          'urutan' => 4,
          'active' => 1,
          'created_at' => '2018-11-12 13:37:06',
          'updated_at' => '2018-12-04 10:18:00',
        ),
        4 =>
          array(
          'id' => 5,
          'question' => '5. Bagaimana Cara Mendaftar untuk mendapatkan pekerjaan dan menjadi wirausaha yang dibina oleh Pemprov DKI Jakarta ?',
          'answer' => '<p>Dengan Mendaftar Online melalui website PKT yang ditunjuk oleh Pemprov DKI Jakarta dan membawa dokumen yang asli ke Kecamatan atau ke tempat Instansi Pemprov DKI Jakarta yang mengadakan pelatihan tersebut.</p>',
          'urutan' => 5,
          'active' => 1,
          'created_at' => '2018-11-12 13:38:25',
          'updated_at' => '2018-12-04 10:18:00',
        ),
        5 =>
          array(
          'id' => 6,
          'question' => '6. Dokumen Persyaratan apa saja yang dibutuhkan untuk mengikuti PKT Pemprov DKI Jakarta ?',
          'answer' => '<p>1) Fotocopy dan ASLI KTP dan KK</p><p>2) Membuat surat pernyataan (salah satu)&nbsp;</p><p>&nbsp; &nbsp; &nbsp;a) Belum memiliki &nbsp;pekerjaan</p><p>&nbsp; &nbsp; &nbsp;b) Memiliki rencana &nbsp;membuka usaha dan</p><p>&nbsp; &nbsp; &nbsp;c) Memiliki rencana mengembangkan usaha</p><p>3) Membuat Surat pernyataan akan bersungguh-sungguh untuk berpartisipasi dalam program peningkatan kapasitas wirausaha.</p>',
          'urutan' => 6,
          'active' => 1,
          'created_at' => '2018-11-12 13:41:24',
          'updated_at' => '2018-12-04 10:18:00',
        ),
        6 =>
          array(
          'id' => 7,
          'question' => '7. Pelatihan apa yang didapat oleh masyarakat yang mendaftar sebagai Pencari Kerja dan Wirausaha?',
          'answer' => '<p><strong>1) Pelatihan Dasar</strong></p><p>Pelatihan yang diikuti oleh masyarakat yang mendaftar sebagai Pencari Kerja dan Memulai Usaha yang dilakukan secara berjenjang :</p><p>&nbsp; &nbsp; &nbsp;a) Motivasi dan Kewirausahaan.</p><p>&nbsp; &nbsp; &nbsp;b) Ide dan konsep usaha.</p><p>&nbsp; &nbsp; &nbsp;c) Pelatihan SLIK (Sistem Layanan Informasi Konsumen), IUMK, BPJS Kesehatan dan Ketenagakerjaan.</p><p>&nbsp; &nbsp; &nbsp;d) Perencanaan, Pengelolaan dan Pelaporan Dasar Keuangan melalui Aplikasi.</p><p><strong>2) Pelatihan Hard Skill</strong></p><p>Pelatihan yang diikuti oleh masyarakat yang mendaftar sebagai Pencari Kerja.</p><p><strong>3) Pelatihan Tingkat Lanjut</strong></p><p>Latihan yang ditujukan bagi wirausaha naik kelas yang ingin mengembangkan usahanya dengan materi pelatihan paling sedikit memuat :</p><p>&nbsp; &nbsp; &nbsp;a) Orientasi &nbsp;pengembangan kewirausahaan.</p><p>&nbsp; &nbsp; &nbsp;b) Peningkatan &nbsp;kemampuan spesialisasi usaha dan manajemen usaha.</p>',
          'urutan' => 7,
          'active' => 1,
          'created_at' => '2018-11-12 13:57:12',
          'updated_at' => '2018-12-04 10:19:32',
        ),
      ));
    } catch (\Exception $ex) {
      //
    }

    $this->command->info('FAQs data seeded');

  }
}