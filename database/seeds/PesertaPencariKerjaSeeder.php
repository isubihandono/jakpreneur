<?php

use App\Models\JenisUsaha;
use App\Models\PesertaPencariKerja;

class PesertaPencariKerjaSeeder extends CsvBaseSeeder
{
  public function run()
  {
    // no;nik;email;ponsel;alamat;jenis_kelamin;tempat_lahir;tgl_lahir;agama;status_kawin;status_keluarga;pendidikan;kewarganegaraan;no_rt;no_rw;kelurahan;kecamatan;kabupaten;provinsi;kode_pos;kode_skpd;jenis_usaha_id;kelompok_sasaran_id;urutan_tahapan;pelatihan_id;pelatihan_angkatan_id;
    $this->command->info('START: Peserta Pencari Kerja data seed!');
    $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/peserta_pencari_kerja.csv', ';', true);
    foreach ($seedData as $seed) {
      $this->doSeeder($seed);
    }
    $this->command->info('FINISH: Peserta Pencari Kerja data seed!');
  }

  public function doSeeder($k)
  {
    // try {
      // $jenis_usaha = JenisUsaha::where('nama', $k['JENIS_USAHA'])->first();
      // $jenis_usaha_id = $jenis_usaha ? $jenis_usaha->id : null;
      // $urutan = $k['KELOMPOK_SASARAN'] == 1 && $k['STATUS_WIRAUSAHA'] > 2 ? 2 : $k['STATUS_WIRAUSAHA'];
      $item = PesertaPencariKerja::firstOrCreate(['nama' => $k['nama'], 'nik' => $k['nik'], 'kk' => $k['kk']]);
      $item->update([
        'email' => $k['email'],
        'ponsel' => $k['ponsel'],
        'alamat' => $k['alamat'],
        'jenis_kelamin' => $k['jenis_kelamin'],
        'tempat_lahir' => $k['tempat_lahir'],
        'tgl_lahir' => $k['tgl_lahir'],
        'agama' => $k['agama'],
        'status_kawin' => $k['status_kawin'],
        'status_keluarga' => $k['status_keluarga'],
        'pendidikan' => $k['pendidikan'],
        'kewarganegaraan' => $k['kewarganegaraan'],
        'no_rt' => $k['no_rt'],
        'no_rw' => $k['no_rw'],
        'kelurahan' => $k['kelurahan'],
        'kecamatan' => $k['kecamatan'],
        'kabupaten' => $k['kabupaten'],
        'provinsi' => $k['provinsi'],
        'kode_pos' => $k['kode_pos'],
        'kode_skpd' => $k['kode_skpd'],
        'jenis_usaha_id' => $k['jenis_usaha_id'],
        'kelompok_sasaran_id' => $k['kelompok_sasaran_id'],
        'urutan_tahapan' => $k['urutan_tahapan'],
        'pelatihan_id' => $k['pelatihan_id'],
        'pelatihan_angkatan_id' => $k['pelatihan_angkatan_id'],
      ]);
      $this->command->info($k['no'].': ' . $k['nik'] . ' ' . $k['nama']);
    // } catch (\Exception $ex) {
    //   $this->command->info('Seed ERROR: ' . $k['NIK'] . ' ' . $k['NAMA_LGKP']) . ' -> ' . $ex->getMessage();
    // }
  }
}
