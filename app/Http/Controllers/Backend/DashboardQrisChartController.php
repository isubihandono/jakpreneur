<?php

namespace App\Http\Controllers\Backend;

use App\Http\Resources\UserQrisResource;
use App\Models\PesertaEvent;
use App\Models\PesertaIndikator;
use Hashids\Hashids;
use App\Models\QrisTransaction;
use App\Models\ProfilPeserta;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\UsersQris;
use App\Models\Events;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle;
use App\Http\Resources\DashboardKDetailsEventQrisResource;

class DashboardQrisChartController extends BackendController
{

  public function omsetChart(Request $request){
    $tahun = $request->tahun;
    $nik = $request->owner_nik;

    $profil = ProfilPeserta::where('nik', $nik)->first();
    try {
      $id = $profil->id;
      // $id = '415356';
    } catch (\Throwable $th) {
      //throw $th;
    }

    $data = $this->getStatistikOmset($tahun, $id);
    return response()->json($data);
  }


  public function getStatistikOmset($tahun, $id)
  {
    $jenis_input = 'omset';
    $years = collect(explode(',', $tahun));

    $query = DB::connection(config('database.replica'))->table('peserta_indikators');
    $query = $query->select(
      config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT( tanggal_input, '%m' ) bulan") : \DB::raw("TO_CHAR( tanggal_input, 'MM' ) bulan"),
      config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
      'peserta_indikators.is_validated',
      'peserta_indikators.nilai as nilai',
      )
      ->where('peserta_indikators.peserta_id', $id)
      ->where('is_validated', 1)
      ->where('peserta_indikators.jenis_indikator', $jenis_input)
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key==0 ? 'where' : 'orWhere';
          $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
        }
      })
      // ->whereIn(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), collect([$tahun]))
      ->get();

      $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
        $month = str_pad($m, 2, "0", STR_PAD_LEFT);
        $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
        return $res;
      }));

      $result = $years->map(function($year) use ($query, $bulan){
        $months = $query->where('tahun', $year);

        $output = $bulan->map(function ($month, $key) use ($year,$months) {
          $total = $months->where('bulan', $key)->sum('nilai');
          return [
            'bulan' => $month,
            'tahun' => $year,
            'jumlah' => $total
          ];
        });

        return $output->values();
      });

      return $result;
    }


    public function qrisChart(Request $request)
    {
      $tahun = $request->tahun;
      $nik = $request->owner_nik;

      $profil = ProfilPeserta::where('nik', $nik)->first();
      try {
        $id = $profil->id;
        // $id = '415356';
      } catch (\Throwable $th) {
        //throw $th;
      }

      $data = $this->getStatistikQris($tahun, $id);
      return response()->json($data);
    }


    public function getStatistikQris($tahun, $id)
    {
      $years = collect(explode(',', $tahun));
      $query = QrisTransaction::select(
        \DB::raw("TO_CHAR(TRX_TIME, 'MM') as bulan"),
        \DB::raw("TO_CHAR(TRX_TIME, 'YYYY') as tahun"),
        'TRX_AMOUNT as nilai'
        )
        ->join('profil_peserta', 'profil_peserta.nik','=','qris_transaction.owner_nik')
        ->where('profil_peserta.id', $id)
        ->where(function ($q) use ($years) {
          foreach ($years as $key => $value) {
            $where = $key == 0 ? 'where' : 'orWhere';
            $q->$where(\DB::raw("TO_CHAR(TRX_TIME, 'YYYY')"), $value);
          }
        });
      //  dd(getQueries($query));
        $query = $query->get();

        $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
          $month = str_pad($m, 2, "0", STR_PAD_LEFT);
          $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
          return $res;
        }));

        $result = $years->map(function($year) use ($query, $bulan){
          $months = $query->where('tahun', $year);

          $output = $bulan->map(function ($month, $key) use ($year,$months) {
            $total = $months->where('bulan', $key)->sum('nilai');
            return [
              'bulan' => $month,
              'tahun' => $year,
              'jumlah' => $total
            ];
          });

          return $output->values();
        });

        return $result;

      }


      public function asetChart(Request $request)
      {
        $tahun = $request->tahun;
        $nik = $request->owner_nik;

        $profil = ProfilPeserta::where('nik', $nik)->first();
        try {
          $id = $profil->id;
          // $id = '415356';
        } catch (\Throwable $th) {
          //throw $th;
        }

        $data = $this->getStatistikAset($tahun, $id);
        return response()->json($data);
      }


      public function getStatistikAset($tahun, $id)
      {
        $jenis_input = 'aset';
        $years = collect(explode(',', $tahun));

        $query = DB::connection(config('database.replica'))->table('peserta_indikators');
        $query = $query->select(
          config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
          'peserta_indikators.nilai as nilai',
          'peserta_indikators.jenis_input as jenis_input'
          )
          ->where('peserta_indikators.peserta_id', $id)
          ->where('is_validated', 1)
          ->where('peserta_indikators.jenis_indikator', $jenis_input)
          ->where(function ($q) use ($years) {
            foreach ($years as $key => $value) {
              $where = $key == 0 ? 'where' : 'orWhere';
              $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
            }
          })
          // ->whereIn(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), collect([$tahun]))
          ->get();

          $periodes = collect(['semester1'=>'Semester 1', 'semester2'=>'Semester 2']);

          $result = $years->map(function ($year) use ($query, $periodes) {
            $tahun = $query->where('tahun', $year);

            $output = $periodes->map(function ($periode, $key) use ($year, $tahun) {
              $jumlah = $tahun->where('jenis_input', $key)->sum('nilai');

              $period = explode(' ', $periode);
              $period = implode("\n ", $period);

              return [
                'periode' => $period,
                'tahun' => $year,
                'jumlah' => $jumlah
              ];
            });

            return $output->values();
          });

          return $result->sortBy('tahun')->values();
        }


        public function tenagaKerjaChart(Request $request)
        {
          $tahun = $request->tahun;
          $nik = $request->owner_nik;

          $profil = ProfilPeserta::where('nik', $nik)->first();
          try {
            $id = $profil->id;
            // $id = '415356';
          } catch (\Throwable $th) {
            //throw $th;
          }

          $data = $this->getStatistikTenagaKerja($tahun, $id);
          return response()->json($data);
        }


        public function getStatistikTenagaKerja($tahun, $id)
        {
          $jenis_input = 'tenaga_kerja';
          $years = collect(explode(',', $tahun));

          $query = new PesertaIndikator;
          $query->setConnection(config('database.replica'));
          $query = $query->select(
            config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
            'peserta_indikators.nilai as nilai',
            'peserta_indikators.jenis_input as jenis_input'
            )
            ->where('peserta_indikators.peserta_id', $id)
            ->where('is_validated', 1)
            ->where('peserta_indikators.jenis_indikator', $jenis_input)
            ->where(function ($q) use ($years) {
              foreach ($years as $key => $value) {
                $where = $key == 0 ? 'where' : 'orWhere';
                $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
              }
            })
            // ->whereIn(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), collect([$tahun]))
            ->get();

            $periodes = collect(['semester1' => 'Semester 1', 'semester2' => 'Semester 2']);

            $result = $years->map(function ($year) use ($query, $periodes) {
              $tahun = $query->where('tahun', $year);

              $output = $periodes->map(function ($periode, $key) use ($year, $tahun) {
                $jumlah = $tahun->where('jenis_input', $key)->sum('nilai');

                $period = explode(' ', $periode);
                $period = implode("\n ", $period);

                return [
                  'periode' => $period,
                  'tahun' => $year,
                  'jumlah' => $jumlah
                ];
              });

              return $output->values();
            });

            return $result->sortBy('tahun')->values();
          }


        }
