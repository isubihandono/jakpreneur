<?php

namespace App\Console\Commands;

use App\Models\PesertaPemodalanIntegrasi;
use App\Models\PesertaPemodalanIntegrasiStatus;
use App\Repositories\Contracts\PesertaPemodalanIntegrasiRepository;
use App\Services\BankDKIApi;
use Illuminate\Console\Command;

class UpdateStatusPemodalanBankDki extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pemodalan:updatestatus';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Status Pemodalan Integrasi Bank DKI';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    protected $pesertaPemodalan;
    public function __construct(PesertaPemodalanIntegrasiRepository $pesertaPemodalan)
    {
        parent::__construct();
        $this->pesertaPemodalan = $pesertaPemodalan;
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
      $this->info('=================TASK STARTED=================');
      $this->info('');

      $data = PesertaPemodalanIntegrasi::with('peserta')->where('status_pemodalan', 0)->get();
      foreach ($data as $key => $value) {
        // check tracking status
        $dataTracking = [
          'nik' => $value->peserta->nik,
          'nomor_aplikasi' => $value->nomor_pengajuan
        ];
        $tracking = $this->pesertaPemodalan->trackingStatus($dataTracking);
        if($tracking['status'] === 1){
          $step = collect($tracking['data']->step);
          $dataUpdate = $step->each(function($row) use($value){
            $where = [
              'pemodalan_id' => $value->id,
              'kode' => $row->kode,
            ];
            $dataUpdate = [
              'label' => $row->label,
              'tanggal' => $row->tanggal,
              'status' => $row->status,
              'id_status' => @$row->id_status,
              'keterangan' => $row->keterangan,
              'step' => $row->step,
              'updated_at' => now('Asia/Jakarta'),
            ];
            $updateStatus = PesertaPemodalanIntegrasiStatus::where($where)->update($dataUpdate);
            $dataUpdate ? $this->info("==== BERHASIL UPDATE DATA {$value->id} LABEL {$row->label} ====") : null;
          });
        }
      }
      $this->info('=================TASK FINISHED=================');
    }
}
