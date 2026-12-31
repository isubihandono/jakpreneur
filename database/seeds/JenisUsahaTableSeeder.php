<?php

use App\Models\JenisUsaha;
use Illuminate\Database\Seeder;

class JenisUsahaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @throws \InvalidArgumentException
     * @throws \Illuminate\Database\Eloquent\MassAssignmentException
     */
    public function run()
    {
      $jenis = [
        ['nama'=>'Makanan dan Minuman','keterangan'=>'Usaha berkaitan dengan makanan dan minuman'],
        ['nama'=>'Elektronik','keterangan'=>'Komputer, TV, Ponsel dan aksesorisnya'],
        ['nama'=>'Otomotif','keterangan'=>'Motor Mobil dan aksesorisnya'],
        ['nama'=>'Teknologi','keterangan'=>'Jasa web, aplikasi dan social media'],
        ['nama'=>'Pendidikan','keterangan'=>'Les, kursus dan sejenisnya'],
        ['nama'=>'Fashion','keterangan'=>'Usaha terkait penyediaan model pakain, tas dan aksesories penampilan lainnya'],
        ['nama'=>'Agrobisnis','keterangan'=>'Pertanian dan perkebunan'],
        ['nama'=>'Seni Musik / Rupa / Teater / Tari','keterangan'=>''],
        ['nama'=>'Kerajinan / Souvenir','keterangan'=>''],
        ['nama'=>'Steam Motor / Mobil','keterangan'=>''],
        ['nama'=>'Menjahit / Bordir','keterangan'=>''],
        ['nama'=>'Service Elektronik ','keterangan'=>''],
        ['nama'=>'Service Kendaraan','keterangan'=>''],
        ['nama'=>'Tata Rias Pengantin dan Salon','keterangan'=>''],
        ['nama'=>'Sablon dan Design Grafis','keterangan'=>''],
      ];

      foreach ($jenis as $item) {
        $row = JenisUsaha::where('nama',$item['nama'])->first();
        $row ? $row->update($item) : JenisUsaha::create($item);
        // $this->command->info('Seed Jenis Usaha: ' . $item['nama']);
      }

      $this->command->info('Jenis Usaha seeded!');
    }
}
