<?php

use App\Models\Provinsi;

class ProvinsiKemendagriSeeder extends CsvBaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      // id;nama;id_kemendagri;name_kemendagri
      $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/kemendagri/provinsi.csv', ';', true);
      $this->command->getOutput()->progressStart(count($seedData));
      foreach ($seedData as $data) {
        $skpd = Provinsi::firstOrCreate(['id' => $data['id']]);
        $skpd->update([
          'id_kemendagri' => $data['id_kemendagri'],
          'nama_kemendagri' => $data['nama_kemendagri'],
        ]);
        $this->command->getOutput()->progressAdvance();
      }
      $this->command->getOutput()->progressFinish();
      $this->command->info('Provinsi Kemendagri seeded!');
    }
}
