<?php

use Illuminate\Database\Seeder;

class IndoRegionKabupatenSeeder extends Seeder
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
        $kabupaten = CsvDataGetter::getDataKabupaten();

        // Insert Data to Database
        DB::table('ref_kabupaten')->insert($kabupaten);
    }
}
