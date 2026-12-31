<?php
use App\Models\Skpd;

class SkpdTableSeeder extends CsvBaseSeeder
{

  public function run()
  {
    // kodeunit;namaskpd;isskpd;isukpd;isuke;wilayah;bidang;komisi
    $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/ref_skpd.csv', ';', true);
    foreach ($seedData as $k) {
      $skpd = Skpd::firstOrCreate(['kode'=>$k['kodeunit'],'nama' => $k['namaskpd']]);
      $skpd->update([
        'is_skpd' => $k['isskpd'],
        'is_ukpd' => $k['isukpd'],
        'is_uke' => $k['isuke'],
        'wilayah' => $k['wilayah'],
        'bidang' => $k['bidang'],
        'komisi' => $k['komisi'],
      ]);
      // $this->command->info('Seed SKPD: ' . $k['kodeunit'].' '.$k['namaskpd']);
    }

    $this->command->info('SKPD seeded!');
  }

}