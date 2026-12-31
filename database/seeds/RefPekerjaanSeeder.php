<?php

use App\Models\Pekerjaan;

class RefPekerjaanSeeder extends CsvBaseSeeder
{

  public function run()
  {
    // ID;NAMA
    $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/ref_pekerjaan.csv', ',', true);
    foreach ($seedData as $k) {
      Pekerjaan::firstOrCreate([
        'id' => $k['id'],
        'nama' => $k['nama'],
      ]);
    }

    $this->command->info('Jenis Pekerjaan seeded!');
  }
}
