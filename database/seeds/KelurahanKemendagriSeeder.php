<?php

use App\Models\Kelurahan;

class KelurahanKemendagriSeeder extends CsvBaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      // id;kecamatan_id;nama;id_kemendagri;id_kecamatan_kemendagri;nama_kemendagri
      $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/kemendagri/kelurahan.csv', ';', true);
    $this->command->getOutput()->progressStart(count($seedData));

      foreach ($seedData as $data) {
        $skpd = Kelurahan::firstOrCreate(['id' => $data['id']]);
        $skpd->update([
          'id_kemendagri' => $data['id_kemendagri'],
          'id_kecamatan_kemendagri' => $data['id_kecamatan_kemendagri'],
          'nama_kemendagri' => $data['nama_kemendagri'],
        ]);
        $this->command->getOutput()->progressAdvance();
      }

      $this->command->getOutput()->progressFinish();
      $this->command->info('Kelurahan Kemendagri seeded!');
    }
}
