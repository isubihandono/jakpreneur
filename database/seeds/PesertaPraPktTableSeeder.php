<?php

use App\Models\JenisUsaha;
use App\Models\PesertaPraPkt;

class PesertaPraPktTableSeeder extends CsvBaseSeeder
{
  public function run()
  {
    // NU;NIK;EMAIL;NO_HP;ALAMAT_KTP;ALAMAT_DOM;ALAMAT_USAHA;JENIS_KELAMIN;JENIS_USAHA;KELOMPOK_SASARAN;STATUS_WIRAUSAHA;WILAYAH;KODE_SKPD;NO_PROP;NO_KAB;NO_KEC;NO_KEL;NO_RW;NO_RT;ALAMAT;NO_KK;NAMA_LGKP;ID_JENKEL;NAMA_KEL;NAMA_KEC;NAMA_KAB;JWSNM
    $this->command->info('START: Peserta Pra PKT data seed!');
    $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/peserta_pra_pkt.csv', ';', true);
    foreach ($seedData as $seed) {
      $this->doSeeder($seed);
    }
    $this->command->info('FINISH: Peserta Pra PKT data seed!');
  }

  public function doSeeder($k)
  {
    // try {
      $jenis_usaha = JenisUsaha::where('nama', $k['JENIS_USAHA'])->first();
      $jenis_usaha_id = $jenis_usaha ? $jenis_usaha->id : null;
      $urutan = $k['KELOMPOK_SASARAN'] == 1 && $k['STATUS_WIRAUSAHA'] > 2 ? 2 : $k['STATUS_WIRAUSAHA'];
      $item = PesertaPraPkt::firstOrCreate(['nama' => $k['NAMA_LGKP'], 'nik' => $k['NIK'], 'no_kk' => $k['NO_KK']]);
      $item->update([
        'email' => $k['EMAIL'],
        'ponsel' => $k['NO_HP'],
        'alamat_ktp' => $k['ALAMAT_KTP'],
        'alamat_domisili' => $k['ALAMAT_DOM'],
        'alamat_usaha' => $k['ALAMAT_USAHA'],
        'jenis_kelamin' => $k['JENIS_KELAMIN'],
        'jenis_usaha_id' => $jenis_usaha_id,
        'kelompok_sasaran_id' => $k['KELOMPOK_SASARAN'],
        'urutan_tahapan' => $urutan,
        'wilayah' => $k['WILAYAH'],
        'kode_skpd' => $k['KODE_SKPD'],
        'no_prop' => $k['NO_PROP'],
        'no_kab' => $k['NO_KAB'],
        'no_kec' => $k['NO_KEC'],
        'no_kel' => $k['NO_KEL'],
        'no_rw' => $k['NO_RW'],
        'no_rt' => $k['NO_RT'],
        'nama_kel' => $k['NAMA_KEL'],
        'nama_kec' => $k['NAMA_KEC'],
        'nama_kab' => $k['NAMA_KAB'],
        'jwsnm' => $k['JWSNM'],
      ]);
      $this->command->info($k['NU'].': ' . $k['NIK'] . ' ' . $k['NAMA_LGKP']);
    // } catch (\Exception $ex) {
    //   $this->command->info('Seed ERROR: ' . $k['NIK'] . ' ' . $k['NAMA_LGKP']) . ' -> ' . $ex->getMessage();
    // }
  }

  // //@override
  // public function seedFromCSV($filename, $deliminator = ',', $parse_header = true)
  // {
  //   if (!file_exists($filename) || !is_readable($filename)) {
  //     return false;
  //   }

  //   $header = null;
  //   $data = array();
  //   if (($handle = fopen($filename, 'r')) !== false) {
  //     if ($parse_header) {
  //       $header = fgetcsv($handle, 1000, $deliminator);
  //     }
  //     while (($row = fgetcsv($handle, 1000, $deliminator)) !== false) {
  //       // if(!$header) {
  //       //   $header = $row;
  //       // } else {
  //       //   $data[] = array_combine($header, $row);
  //       // }
  //       if ($parse_header) {
  //         $this->doSeeder(array_combine($header, $row));
  //       } else {
  //         $this->doSeeder($row);
  //       }
  //     }
  //     fclose($handle);
  //   }

  //   return $data;
  // }
}
