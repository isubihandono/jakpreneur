<?php
use App\Models\Skpd;

class RefSkpdNewSeeder extends CsvBaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      \DB::statement('SET FOREIGN_KEY_CHECKS=0');
      \DB::table('ref_skpd')->truncate();
      // kodeunit;namaskpd;isskpd;isukpd;isuke;wilayah;bidang;komisi;tahun_aktif;kode_lama;kode_baru
      $seedData = $this->seedFromCSV(base_path() . '/database/seeds/data/ref_skpd_new.csv', ';', true);
      foreach ($seedData as $k) {
        $skpd = Skpd::firstOrCreate(['kode' => $k['kodeunit'], 'nama' => $k['namaskpd'], 'tahun_aktif' => $k['tahun_aktif']]);
        $skpd->update([
          'id_induk' => strlen($k['id_induk']) > 0 ? $k['id_induk'] : NULL,
          'is_skpd' => $k['isskpd'],
          'is_ukpd' => $k['isukpd'],
          'is_uke' => strlen($k['isuke']) > 0 ? $k['isuke'] : 0,
          'wilayah' => $k['wilayah'],
          'bidang' => $k['bidang'],
          'komisi' => $k['komisi'],
          'description' => $k['description'],
          'program' => $k['program'],
          'tahun_aktif' => $k['tahun_aktif'],
          'kode_lama' => $k['kode_lama'],
          'kode_baru' => $k['kode_baru'],
        ]);
      }

      DB::statement('SET FOREIGN_KEY_CHECKS=1;');
      $this->command->info('New SKPD seeded!');
    }
}
