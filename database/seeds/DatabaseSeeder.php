<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        $this->call(UsersTableSeeder::class);
        $this->call(FaqsTableSeeder::class);
        // $this->call(PostsTableSeeder::class);
        $this->call(JenisPerizinanTableSeeder::class);
        $this->call(JenisUsahaTableSeeder::class);
        $this->call(KodePosTableSeeder::class);
        $this->call(SkpdTableSeeder::class);
        $this->call(RefTahapanTableSeeder::class);
        $this->call(RefAktifitasTahapanTableSeeder::class);
        $this->call(RefJenisDokumenTableSeeder::class);
        $this->call(RefPelatihanDokumenTableSeeder::class);
        $this->call(RefPelatihanDokumenCeklisTableSeeder::class);
        $this->call(RefKelompokSasaranTableSeeder::class);
        $this->call(RefKelompokSasaranTahapanTableSeeder::class);
        $this->call(RefKelompokSasaranAktifitasTableSeeder::class);
        $this->call(RefPekerjaanSeeder::class);
        
        // add seeder cabang_dki table
        $this->call(CabangDKITableSeeder::class);
    }
}
