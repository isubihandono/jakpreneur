<?php
use App\Models\JenisPerizinan;

class JenisPerizinanTableSeeder extends CsvBaseSeeder
{

  public function run()
  {
    // NO;KODE;NAMA;KETERANGAN
    $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/ref_jenis_perizinan.csv', ';', true);
    foreach ($seedData as $k) {
      $item = JenisPerizinan::firstOrCreate([
        'id' => $k['NO'],
        'kode' => $k['KODE'],
        'nama'=>$k['NAMA'],         
      ]);
      $item->update(['keterangan'=>$k['KETERANGAN']]);

      // $this->command->info('Seed Jenis Perizinan: ' . $k['KODE'] . ' ' . $k['NAMA']);
    }

    $this->command->info('Jenis Perizinan seeded!');
  }

}