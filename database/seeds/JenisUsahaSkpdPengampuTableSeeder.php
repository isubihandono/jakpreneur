<?php

use App\Models\V2\JenisUsahaSKPDPengampu;

class JenisUsahaSkpdPengampuTableSeeder extends CsvBaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/ref_jenis_usaha_skpd_pengampu.csv', ',', true);
        foreach ($seedData as $jenisUsaha) {
          $isExist = JenisUsahaSKPDPengampu::find($jenisUsaha['ID']);
          if(!$isExist) {
            JenisUsahaSKPDPengampu::create([
              'id'                  => $jenisUsaha['ID'],
              'jenis_usaha_kbli_id' => $jenisUsaha['JENIS_USAHA_KBLI_ID'],
              'skpd_id'             => $jenisUsaha['SKPD_ID'],
              'created_at'          => now('Asia/Jakarta'),
              'updated_at'          => null
            ]);
          }
        }

        $this->command->info('Jenis Usaha SKPD Pengampu Table seeded!');
    }
}
