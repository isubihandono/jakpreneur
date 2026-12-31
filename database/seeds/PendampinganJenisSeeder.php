<?php

use App\Models\PendampinganJenis;
use Illuminate\Database\Seeder;

class PendampinganJenisSeeder extends Seeder
{

  /**
   * Auto generated seed file
   *
   * @return void
   */
  public function run()
  {
    // \DB::table('pendampingan_jenis')->delete();
    try {
      $data = [
        ['id' => 1, 'nama' => 'Pelatihan'],
        ['id' => 2, 'nama' => 'Perizinan'],
        ['id' => 3, 'nama' => 'Pemasaran'],
        ['id' => 4, 'nama' => 'Pelaporan Keuangan'],
        ['id' => 5, 'nama' => 'Pemodalan'],
        ['id' => 99, 'nama' => 'Pendampingan Lainnya'],
      ];
      // \DB::table('pendampingan_jenis')->insert($data);
      foreach ($data as $d) {
        PendampinganJenis::firstOrCreate($d);
        $this->command->info($d['id'] . ' -> ' . $d['nama']);
      }
    } catch (\Exception $ex) {
      //;
    }

    $this->command->info('Jenis Pendampingan PKT data seeded');
  }
}
