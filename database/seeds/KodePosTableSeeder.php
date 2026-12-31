<?php
use App\Models\KodePos;

class KodePosTableSeeder extends CsvBaseSeeder
{

  public function run()
  {
    // id_kel;nama_kel;id_prov;id_kota;id_kec;kode_pos
    $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/ref_kodepos.csv', ';', true);
    foreach ($seedData as $k) {
      $skpd = KodePos::firstOrCreate([
        'id_kel' => $k['id_kel'],
        'nama_kel' => $k['nama_kel'],
        'id_prov' => $k['id_prov'],
        'id_kota' => $k['id_kota'],
        'id_kec' => $k['id_kec'],
        'kode_pos' => $k['kode_pos'],
      ]);
      // $this->command->info('Seed Kode Pos: ' . $k['kode_pos'] . ' ' . $k['nama_kel']);
    }

    $this->command->info('Kode Pos seeded!');
  }

}