<?php

namespace App\Console\Commands;

use App\Models\Tahapan;
use App\Services\PtspApi;
use Illuminate\Support\Arr;
use App\Models\ProfilPeserta;
use App\Models\JenisPerizinan;
use App\Models\PesertaTahapan;
use Illuminate\Console\Command;
use App\Models\PesertaPerizinan;
use Illuminate\Support\Facades\DB;
use App\Models\Traits\HasStatistic;
use Illuminate\Support\Facades\Log;
use App\Models\PesertaKelompokSasaran;

class AutoPerizinan extends Command
{
    use HasStatistic;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'perizinan:start
                            { --report : Menampilkan hasil proses }
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Otomatisasi perizinan v2.0.0';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    protected $ptsp;
    protected $finish_data;
    protected $report;

    public function __construct(PtspApi $ptsp)
    {
        parent::__construct();
        $this->ptsp = $ptsp;
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
      $this->report = $this->option('report');
      $this->getPesertaKelompokSasaran();
    }

    public function getPesertaKelompokSasaran()
    {
      $this->statistic_start();
      $this->info('=================TASK STARTED=================');
      $this->info('');

      $rows = \DB::table('peserta_kelompok_sasaran')
      ->select('peserta_kelompok_sasaran.peserta_id', 'peserta_kelompok_sasaran.id', 'profil_peserta.nik')
      ->join('profil_peserta', 'profil_peserta.id', 'peserta_kelompok_sasaran.peserta_id')
      ->where('peserta_kelompok_sasaran.active', 1)
      ->groupBy(['peserta_kelompok_sasaran.peserta_id', 'peserta_kelompok_sasaran.id', 'profil_peserta.nik'])
      ->get();

      $count = $rows->count();
      $this->output->progressStart($count);

      foreach ($rows as $data) {
        $iumk = $this->getPerijinanByNik($data);
        $hasIumk = !$iumk['items']->isEmpty();
        if($hasIumk) {
          $this->process($data, $iumk, $hasIumk);
        }
        $this->output->progressAdvance();
      }
      $this->output->progressFinish();
      $this->statistic_finish(true);

      if($this->report) {
        $unique = collect($this->finish_data)->unique();
        $headers = ['peserta_id', 'nama_usaha', 'nomor', 'no_permohonan', 'status'];
        $map = $unique->map(function($item) use ($headers){
          return collect($item)->only($headers)->toArray();
        });
        $this->table($headers, $map);
        $this->info('');
      }
      $this->info('=================TASK FINISHED=================');
    }

    public function getPerijinanByNik($peserta)
    {
      $peserta = \DB::table('profil_peserta')->where('id', $peserta->peserta_id)->first();
      $output = $this->ptsp->getPerijinanLocalByNik($peserta->nik);
      return $output;
    }

    public function process($pks, $iumk, $match)
    {
      if($match) {
        foreach ($iumk['items'] as $data) {
          $perizinan = $this->checkPesertaPerizinan($pks, $data);
          $have = (bool) $perizinan; //true = edit, false = insert
          $jenis_perizinan = \DB::table('ref_jenis_perizinan')->where('kode', $data['kode'])->first();
          $data_save = [
            'peserta_id' => $pks->peserta_id,
            'peserta_kelompok_sasaran_id' => $pks->id,
            'jenis_perizinan_id' => $jenis_perizinan->id,
            'nama_usaha' => $data['nama_usaha'],
            'alamat_usaha' => $data['alamat_usaha'],
            'nomor' => $data['sk'],
            'keterangan' => $data['keterangan'],
            'tanggal_sk' => $data['tanggal_sk'],
            'masa_berlaku' => $data['masa_berlaku'],
            'lat' => $data['lat'],
            'long' => $data['long'],
            'no_permohonan' => $data['_key'],
            'source' => $data['source'],
            // 'created_at' => \Carbon\Carbon::now(),
            // 'updated_at' => \Carbon\Carbon::now(),
          ];

          if($have) {
            $keyExist = strtolower($perizinan->no_permohonan);
            $key = strtolower($data['_key']);
            if($keyExist != $key) {
              $data_save['updated_at'] = \Carbon\Carbon::now();
              $this->update($data_save, $pks, $perizinan->id);
            }
          }
          else {
            $data_save['created_at'] = \Carbon\Carbon::now();
            $this->insert($data_save, $pks);
          }
        }
      }
    }

    public function checkPesertaPerizinan($pks, $data)
    {
      $result = \DB::table('peserta_perizinan')->where('peserta_id', $pks->peserta_id)
        ->where('peserta_kelompok_sasaran_id', $pks->id)
        ->where('nomor', $data['sk'])
        ->first();

      return $result;
    }

    public function update($data, $pks, $perizinan_id)
    {
      $only = [
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'jenis_perizinan_id',
        'nama_usaha',
        'alamat_usaha',
        'nomor',
        'nik',
        'keterangan',
        'tanggal_sk',
        'mas_berlaku',
        'lat',
        'long',
        'created_at',
        'updated_at',
        'no_permohonan',
      ];
      $data_save = Arr::only($data, $only);

      try {
        $peserta_perizinan = \DB::table('peserta_perizinan')->where('id', $perizinan_id)->update($data_save);
        if ($peserta_perizinan) {
          $data['status'] = 'updated';
          $data['details'] = NULL;
          if($this->report) {
            $this->collectData($data);
          }
          $this->insertLog($data);
          $this->createOrUpdateTahapan($pks);
        }
      } catch (\Illuminate\Database\QueryException $e) {
        $data['status'] = 'update failed';
        $data['details'] = json_encode($e);
          if($this->report) {
            $this->collectData($data);
          }
        $this->insertLog($data);
      }
    }

    public function insert($data, $pks)
    {
      $only = [
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'jenis_perizinan_id',
        'nama_usaha',
        'alamat_usaha',
        'nomor',
        'nik',
        'keterangan',
        'tanggal_sk',
        'mas_berlaku',
        'lat',
        'long',
        'created_at',
        'updated_at',
        'no_permohonan',
      ];
      $data_save = Arr::only($data, $only);

      try {
        $peserta_perizinan = \DB::table('peserta_perizinan')->insert($data_save);

        if ($peserta_perizinan) {
          $data['status'] = 'inserted';
          $data['details'] = NULL;
          if ($this->report) {
            $this->collectData($data);
          }
          $this->insertLog($data);
          $this->createOrUpdateTahapan($pks);
        }
      } catch (\Illuminate\Database\QueryException $e) {
        $data['status'] = 'insert failed';
        $data['details'] = json_encode($e);
        if($this->report) {
          $this->collectData($data);
        }
        $this->insertLog($data);
      }
    }

    public function createOrUpdateTahapan($input)
    {
      $havePerizinan = \DB::table('peserta_perizinan')->where('peserta_id', $input->peserta_id)
      ->where('peserta_kelompok_sasaran_id', $input->id)
      ->count();
      $tahapan = \DB::table('ref_tahapan')->where('urutan', 4)->first();
      $haveTahapan = PesertaTahapan::where('peserta_id', $input->peserta_id)
      ->where('peserta_kelompok_sasaran_id', $input->id)
      ->where('tahapan_id', $tahapan->id)->count();

      if (($havePerizinan == 0 && $haveTahapan == 0) | $haveTahapan == 0) {
        try {
          // create tahapan
          \DB::table('peserta_tahapan')->insert([
            'peserta_id' => $input->peserta_id,
            'peserta_kelompok_sasaran_id' => $input->id,
            'tahapan_id' => $tahapan->id,
            'status_verifikasi' => 'verifikasi_diterima',
            'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
            'status_validasi' => 'validasi_diterima',
            'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
            'active' => false,
            'status' => 'tervalidasi',
            'selesai' => true,
            'created_at' => \Carbon\Carbon::now(),
            'updated_at' => \Carbon\Carbon::now()
          ]);
        } catch (\Illuminate\Database\QueryException $th) {
          Log::error($th);
        }
      }
      else {
        try {
          // update tahapan
          \DB::table('peserta_tahapan')
            ->where('peserta_id', $input->peserta_id)
            ->where('peserta_kelompok_sasaran_id', $input->id)
            ->where('tahapan_id', $tahapan->id)
            ->update([
              'status_verifikasi' => 'verifikasi_diterima',
              'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
              'status_validasi' => 'validasi_diterima',
              'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
              'active' => false,
              'status' => 'tervalidasi',
              'selesai' => true,
              'updated_at' => \Carbon\Carbon::now()
            ]);
        } catch (\Illuminate\Database\QueryException $th) {
          Log::error($th);
        }
      }
    }

    public function collectData($data)
    {
      $this->finish_data[] = $data;
    }

    public function createLog($data)
    {
      return DB::table('log_perizinan_schedulers')->insert($data->toArray());
    }

    public function insertLog($data)
    {
      $data['ip_address'] = \DB::raw("SYS_CONTEXT('USERENV', 'IP_ADDRESS')");
      DB::table('log_perizinan_schedulers')->insert($data);
    }
}
