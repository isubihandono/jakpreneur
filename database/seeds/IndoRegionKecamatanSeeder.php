<?php

use Illuminate\Database\Seeder;

class IndoRegionKecamatanSeeder extends Seeder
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
        $kecamatan = CsvDataGetter::getDataKecamatan();

        // Insert Data to Database
        DB::table('ref_kecamatan')->insert($kecamatan);
    }
}
