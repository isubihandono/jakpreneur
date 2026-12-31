<?php

use App\Models\CabangDki;
use Illuminate\Database\Seeder;

class CabangDKITableSeeder extends CsvBaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // ID_CABANG;NAMA_CABANG
        $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/ref_cabang_dki.csv', ';', true);
        foreach ($seedData as $k) {
            $item = CabangDki::firstOrCreate([
                'id' => $k['id'],
                'id_cabang' => $k['id_cabang'],
                'nama_cabang'=>$k['nama_cabang'],
                'created_at' => now('Asia/Jakarta'),
                'updated_at' => null
            ]);
            $item->update();
        }

        $this->command->info('Cabang DKI seeded!');
    }
}
