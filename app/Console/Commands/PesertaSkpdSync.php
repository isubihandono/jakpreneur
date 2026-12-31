<?php

namespace App\Console\Commands;

use App\Models\Skpd;
use App\Models\Pelatihan;
use App\Models\ProfilPeserta;
use Illuminate\Console\Command;
use App\Models\PesertaPelatihan;
use Illuminate\Support\Facades\DB;

class PesertaSkpdSync extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'pesertaskpd:sync';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Sinkronisasi skpd ke profil peserta';

  /**
   * Create a new command instance.
   *
   * @return void
   */
  public function __construct()
  {
      parent::__construct();
  }

  /**
   * Execute the console command.
   *
   * @return mixed
   */
  public function handle()
  {
    $this->getPesertaSkpd();
  }

  public function getPesertaSkpd()
  {
    $step = 1000;
    $count = PesertaPelatihan::count();
    $remaining = $count % $step;
    $max_step = (($count - $remaining) / $step) + 1;
    for ($i = 0; $i < $max_step; $i++) {
      $offset = $i * $step;
      $data = PesertaPelatihan::offset($offset)
        ->groupBy('peserta_id')
        ->limit($step)
        ->get();
      $this->checkProfilPeserta($data, $i);
    }
  }

  public function checkPeserta($peserta_id)
  {
    $checkPeserta = new ProfilPeserta();
    $checkPeserta = $checkPeserta->where('id', $peserta_id)->count();
    return $checkPeserta;
  }

  public function checkProfilPeserta($rows, $batch_no)
  {
    $peserta = $rows;
    $batch_no =  $batch_no + 1;
    $this->question("batch: {$batch_no}");
    $profilPeserta = new ProfilPeserta();
    foreach ($rows as $peserta) {
      if ($this->checkPeserta($peserta->peserta_id) > 0) {
        $result = $profilPeserta
          ->where('id', $peserta->peserta_id)
          ->whereNull('skpd_id')->count();
        $matchFlag = $result > 0;
        $this->updateProfilPeserta($peserta, $matchFlag);
      }
    }
  }

  public function createLog($status, $data)
  {
    return DB::table('log_sync_peserta_skpd')->insert(
      [
        'peserta_id' => $data->peserta_id,
        'skpd_id' => $data->skpd_id,
        'response' => $status,
        'ip_address' => \Request::ip(),
        "created_at" =>  \Carbon\Carbon::now(),
        "updated_at" => \Carbon\Carbon::now(),
      ]
    );
  }

  public function updateProfilPeserta($peserta, $matchFlag)
  {
    $pelatihan = Pelatihan::find($peserta->pelatihan_id);
    $peserta = $peserta->setAttribute('skpd_id', $pelatihan->skpd_id);
    if($pelatihan) {
      $condition = [
        'id' => $peserta->peserta_id
      ];
      if ($matchFlag) {
        ProfilPeserta::where($condition)->update(['skpd_id' => $pelatihan->skpd_id]);
      }
      $condition['status'] = $matchFlag ? 'updated' : 'already updated';
      $this->createLog($condition['status'], $peserta);
      $this->info(json_encode($condition));
    }
  }
}
