<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Traits\HasStatistic;
use Illuminate\Support\Facades\Log;
use Rap2hpoutre\FastExcel\FastExcel;

class RemovePeserta extends Command
{
  use HasStatistic;
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'peserta:remove
                            { --view : View Only No Delete }
    ';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Remove Unused Peserta yang belum memiliki pendamping/kelompok sasaran';

  /**
   * Create a new command instance.
   *
   * @return void
   */
  protected $success;
  protected $error;
  protected $finish_data;
  protected $view;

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
    $this->view = $this->option('view');
    $this->getPesertaUnused();
  }

  public function getPesertaUnused()
  {
    $this->statistic_start();
    $this->info('=================TASK STARTED=================');
    if($this->view) {
      $this->info('List Success/Error Only Tanpa Proses Delete');
    }
    $this->info('');

    $rows = \DB::table('profil_peserta')
      ->select([
        'users.id as user_id',
        'users.username as registrasi_nik',
        'profil_peserta.nik as user_nik',
        'profil_peserta.id as peserta_id',
      ])
      ->join('users', 'users.profil_id', 'profil_peserta.id')->where('users.profil_type', 'App\Models\ProfilPeserta')
      ->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_kelompok_sasaran');
      })
      ->whereNotIn('profil_peserta.nik', function ($q) {
        $q->select('nik')->from('rekrutmen_pendaftar');
      })
      ->whereNotIn('users.id', function ($q) {
        $q->select('user_id')->from('rekrutmen_pendaftar');
      })
      ->get();

    $count = $rows->count();
    $this->output->progressStart($count);

    foreach ($rows as $data) {
      $this->proses($data);
      $this->output->progressAdvance();
    }

    $this->output->progressFinish();
    $this->statistic_finish(true);

    $headers = ['user_id', 'registrasi_nik', 'user_nik', 'peserta_id'];
    $this->info('=================TASK FINISHED=================');
    $this->info('');
    $this->info('=================SUCCESS=================');
    $unik_success = collect($this->success)->unique();
    $this->info('Total Success : '.$unik_success->count());
    $success = $unik_success->map(function ($item) use ($headers) {
      return collect($item)->only($headers)->toArray();
    });
    $this->exportExcel($success, 'success');
    $this->info('');
    $this->info('=================ERROR=================');
    $unik_error = collect($this->error)->unique();
    $headers_error = ['user_id', 'registrasi_nik', 'user_nik', 'peserta_id', 'error'];
    $this->info('Total Error : ' . $unik_error->count());
    $error = $unik_error->map(function ($item) use ($headers_error) {
      return collect($item)->only($headers_error)->toArray();
    });
    $this->exportExcel($error, 'error');
  }

  public function proses($data)
  {
    try {
      \DB::beginTransaction();
      \DB::table('peserta_dokumen')->where('peserta_id', $data->peserta_id)->delete();
      \DB::table('peserta_profil_usaha')->where('peserta_id', $data->peserta_id)->delete();
      \DB::table('peserta_indikators')->where('peserta_id', $data->peserta_id)->delete();
      \DB::table('peserta_pelatihan_kolaborasi')->where('peserta_id', $data->peserta_id)->delete();
      \DB::table('tahapan_mundur_peserta')->where('peserta_id', $data->peserta_id)->delete();

      \DB::table('profil_peserta')->where('nik', $data->user_nik)->delete();
      \DB::table('role_user')->where('user_id', $data->user_id)->delete();
      \DB::table('users')->where('username', $data->user_nik)->delete();
      \DB::table('peserta_registrasi')->where('nik', $data->registrasi_nik)->delete();

      if($this->view) {
        \DB::rollback();
      }
      else {
        \DB::commit();
      }

      $this->success[] = $data;
      return response()->json(['success' => true]);
    } catch (\Illuminate\Database\QueryException $e) {
      $data->error = json_encode($e->getMessage());
      $this->error[] = $data;
      \DB::rollback();
      Log::error('update_failed', [$e]);
    }
  }

  public function exportExcel($columns, $fileName)
  {
    $currentDate = date('dmY-His');

    // return (new FastExcel($columns))->export("storage\\app\\public\\$fileName-export-$currentDate.xlsx");
    return (new FastExcel($columns))->export("storage/$fileName-export-$currentDate.xlsx");

  }
}
