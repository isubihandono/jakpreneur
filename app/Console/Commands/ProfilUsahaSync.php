<?php

namespace App\Console\Commands;

use DB;
use App\Models\ProfilPeserta;
use Illuminate\Console\Command;
use App\Models\PesertaProfilUsaha;

class ProfilUsahaSync extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'profilusaha:sync';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Aut saepe fugit nam error vero. Nam non sed architecto vero. Velit dolorem voluptates commodi corporis facere consequuntur fugit quibusdam accusamus ratione!';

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
    $this->getPesertaProfilUsaha();
  }

  public function getPesertaProfilUsaha()
  {
    $step = 1000;
    $count = PesertaProfilUsaha::count();
    $remaining = $count % $step;
    $max_step = (($count - $remaining) / $step) + 1;
    for ($i = 0; $i < $max_step; $i++) {
      $offset = $i * $step;
      $data = PesertaProfilUsaha::offset($offset)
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
    $batch_no =  $batch_no + 1;
    $this->question("batch: {$batch_no}");
    $profilPeserta = new ProfilPeserta();
    foreach ($rows as $peserta) {
      if ($this->checkPeserta($peserta->peserta_id) > 0) {
        $result = $profilPeserta
        ->where('id', $peserta->peserta_id)
        ->whereNull('is_have_usaha')->count();

        $matchFlag = $result > 0;
        $this->updateProfilPeserta($peserta, $matchFlag);
      }
    }
  }

  public function createLog($status, $data) {
    $profilUsaha = PesertaProfilUsaha::where('peserta_id', $data->peserta_id)->get()->pluck('id');
    return DB::table('log_sync_profil_usaha')->insert(
      [
        'peserta_id' => $data->peserta_id,
        'profil_usaha_id' => $profilUsaha->implode(','),
        'response' => $status,
        'ip_address' => \Request::ip(),
        "created_at" =>  \Carbon\Carbon::now(),
        "updated_at" => \Carbon\Carbon::now(),
      ]
    );
  }

  public function updateProfilPeserta($peserta, $matchFlag)
  {
    $condition = [
      'id' => $peserta->peserta_id
    ];
    if($matchFlag) {
      ProfilPeserta::where($condition)->update(['is_have_usaha' => $matchFlag]);
    }
    $condition['status'] = $matchFlag ? 'updated' : 'already updated';
    $this->createLog($condition['status'], $peserta);
    $this->info(json_encode($condition));
  }
}
