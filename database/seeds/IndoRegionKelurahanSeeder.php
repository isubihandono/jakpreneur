<?php

use Illuminate\Database\Seeder;
use App\Models\Kelurahan;

class IndoRegionKelurahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @deprecated
     *
     * @return void
     */
    public function run()
    {
        // Get Data
        $kelurahan = CsvDataGetter::getDataKelurahan();

        // Insert Data with Chunk
        DB::transaction(function() use($kelurahan) {
            $collection = collect($kelurahan);
            $parts = $collection->chunk(1000);
            foreach ($parts as $subset) {
              foreach($subset as $k) {
                Kelurahan::firstOrCreate(['id' => $k['id'], 'kecamatan_id' => $k['kecamatan_id'], 'nama' => $k['nama']]);
              }
              // DB::table('ref_kelurahan')->insert($subset->toArray());
            }
        });
    }
}
