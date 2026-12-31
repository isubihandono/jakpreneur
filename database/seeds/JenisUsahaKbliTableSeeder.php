<?php

use App\Models\V2\JenisUsahaKbli;

class JenisUsahaKbliTableSeeder extends CsvBaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/ref_jenis_usaha_kbli.csv', ',', true);
        foreach ($seedData as $jenisUsaha) {
          $isExist = JenisUsahaKbli::where(['kode_kategori' => $jenisUsaha['KODE_KATEGORI'], 'kode_kbli' => $jenisUsaha['KODE_KBLI']])->first();
          if(!$isExist) {
            JenisUsahaKbli::create([
              'id'              => $jenisUsaha['ID'],
              'kode_kategori'   => $jenisUsaha['KODE_KATEGORI'],
              'kategori'        => $jenisUsaha['KATEGORI'],
              'jenis_usaha'     => $jenisUsaha['JENIS_USAHA'],
              'rincian'         => $jenisUsaha['RINCIAN'],
              'kode_kbli'       => $jenisUsaha['KODE_KBLI'],
              'tingkat_resiko'  => $jenisUsaha['TINGKAT_RESIKO'],
              'perizinan_usaha' => $jenisUsaha['PERIZINAN_USAHA'],
              'persyaratan'     => $jenisUsaha['PERSYARATAN'],
              'masa_berlaku'    => $jenisUsaha['MASA_BERLAKU'],
              'kewenangan'      => $jenisUsaha['KEWENANGAN'],
              'kewajiban'       => $jenisUsaha['KEWAJIBAN'],
              'created_by'      => $jenisUsaha['CREATED_BY'],
              'updated_by'      => $jenisUsaha['UPDATED_BY'],
              'created_at'      => now('Asia/Jakarta'),
              'updated_at'      => null,
              'keterangan'      => $jenisUsaha['KETERANGAN'],
              'order'           => $jenisUsaha['ORDER']
            ]);
          }
        }

        $this->command->info('Jenis Usaha KBLI Table seeded!');
    }
}
