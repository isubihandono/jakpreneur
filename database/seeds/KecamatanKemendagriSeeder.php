<?php

use App\Models\Kecamatan;

class KecamatanKemendagriSeeder extends CsvBaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      // id;kabupaten_id;nama;id_kemendagri;id_kabupaten_kemendagri;nama_kemendagri
      $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/kemendagri/kecamatan.csv', ';', true);
      $this->command->getOutput()->progressStart(count($seedData));

      foreach ($seedData as $data) {
        $skpd = Kecamatan::firstOrCreate(['id' => $data['id']]);
        $skpd->update([
          'id_kemendagri' => $data['id_kemendagri'],
          'id_kabupaten_kemendagri' => $data['id_kabupaten_kemendagri'],
          'nama_kemendagri' => $data['nama_kemendagri'],
        ]);
        $this->command->getOutput()->progressAdvance();
      }

      $this->command->getOutput()->progressFinish();
      $this->command->info('Kecamatan Kemendagri seeded!');
    }
}
