<?php

use Illuminate\Database\Seeder;

class PenyelenggaraTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    try {
      \DB::table('ref_penyelenggara')->insert(array(
        0 =>
          array(
            'id' => 1,
            'nama_penyelenggara' => 'SKPD',
            'tipe' => 1,
            'deskripsi' => '',
          ),
        1 =>
          array(
            'id' => 2,
            'nama_penyelenggara' => 'Perguruan Tinggi',
            'tipe' => 2,
            'deskripsi' => '',
          ),
        2 =>
          array(
            'id' => 3,
            'nama_penyelenggara' => 'Aplikator',
            'tipe' => 3,
            'deskripsi' => '',
          ),
        3 =>
          array(
            'id' => 4,
            'nama_penyelenggara' => 'Lembaga Lain',
            'tipe' => 4,
            'deskripsi' => '',
          ),
      ));
    } catch (\Exception $ex) {
      //
    }

    $this->command->info('Penyelenggara data seeded');

  }
}
