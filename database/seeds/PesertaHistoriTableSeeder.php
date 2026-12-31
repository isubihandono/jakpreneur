<?php

use App\Models\PendampingHistori;
use App\Models\ProfilPendamping;
use Illuminate\Database\Seeder;

class PesertaHistoriTableSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @throws \InvalidArgumentException
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   */
  public function run()
  {
    $items = ProfilPendamping::get();

    foreach ($items as $item) {
      $row = PendampingHistori::where('pendamping_id', $item->pendamping_id)->first();
      if (!$row) { //hanya diinput sekali saja untuk import data awal karena sebelumnya tidak ada data history
        $mulai = $item->tgl_mulai ? $item->tgl_mulai : $item->created_at->year . '-01-01';
        $selesai = $item->tgl_selesai ? $item->tgl_selesai : $item->created_at->year . '-12-31';
        PendampingHistori::create([
          'pendamping_id' => $item->id,
          'kasatpel_id' => $item->kasatpel_id,
          'tgl_mulai' => $mulai,
          'tgl_selesai' => $selesai,
          'kode_skpd' => $item->kode_skpd,
          'keterangan' => '',
          'inputer_id' => 1,  //asumsi input oleh admin
          'created_at' => $item->created_at,
          'updated_at' => $item->updated_at,
        ]);
        $item->tgl_mulai  = $mulai;
        $item->tgl_selesai = $selesai;
        $item->save();
        $this->command->info('Seed Pendamping: ' . $item->nama);
      }
    }

    $this->command->info('Pendamping histori seeded!');
  }
}
