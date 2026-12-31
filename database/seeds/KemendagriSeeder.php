<?php

use Illuminate\Database\Seeder;

class KemendagriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      $this->call([
        ProvinsiKemendagriSeeder::class,
        KabupatenKemendagriSeeder::class,
        KecamatanKemendagriSeeder::class,
        KelurahanKemendagriSeeder::class,
      ]);
    }
}
