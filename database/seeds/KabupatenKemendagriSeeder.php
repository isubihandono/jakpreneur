<?php

use App\Models\Kabupaten;

class KabupatenKemendagriSeeder extends CsvBaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      // id;provinsi_id;nama;id_kemendagri;id_provinsi_kemendagri;nama_kemendagri
      $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/kemendagri/kabupaten.csv', ';', true);
      $this->command->getOutput()->progressStart(count($seedData));

      foreach ($seedData as $data) {
        $skpd = Kabupaten::firstOrCreate(['id' => $data['id']]);
        $skpd->update([
          'id_kemendagri' => $data['id_kemendagri'],
          'id_provinsi_kemendagri' => $data['id_provinsi_kemendagri'],
          'nama_kemendagri' => $data['nama_kemendagri'],
        ]);
        $this->command->getOutput()->progressAdvance();
      }

      $this->command->getOutput()->progressFinish();
      $this->command->info('Kabupaten Kemendagri seeded!');
    }
}
