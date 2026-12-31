<?php

namespace App\Http\Controllers\Backend;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class DashboardPemodalanController extends BackendController
{


    //STATISTIK 
    public function statistikTotalPeminjam(){
        $skpd = null;
        try {
        $id = auth()->user()->profil->id;
        $skpd = auth()->user()->profil->skpd;
        } catch (\Throwable $th) {
        //throw $th;
        }
        $kode_skpd = $skpd ? $skpd->kode : '';

        $query = DB::connection(config('database.replica'))
    ->table('peserta_pemodalan_integrasi')
    ->select([
      DB::raw('COUNT(DISTINCT peserta_pemodalan_integrasi.peserta_id) as jumlah'),
    ])->first();
    //return $query->jumlah;
        $data = [
            "total_peserta" => (int) $query->jumlah,
        ];
        return response()->json($data);
        
    }

    public function statistikTotalPengajuan(){
        $query = DB::connection(config('database.replica'))
    ->table('peserta_pemodalan_integrasi')
    ->select([
      DB::raw('COUNT(nomor_pengajuan) as jumlah'),
    ])->first();
    //return $query->jumlah;
        $data = [
            "total_pengajuan" => (int) $query->jumlah,
        ];
        return response()->json($data);
    }

    public function seriesNominalPengajuan(){
        $profil = auth()->user()->profil;

    $query = DB::connection(config('database.replica'))
    ->table('peserta_pemodalan_integrasi')
    ->select([// DB::raw("(CASE WHEN profil_peserta.is_verified = 1 THEN 'Terverifikasi' ELSE 'Belum Terverifikasi' END) as status"),
      DB::raw('case when NOMINAL_PENGAJUAN <= 10000000 then 1
      when NOMINAL_PENGAJUAN > 10000000 and NOMINAL_PENGAJUAN <= 100000000 then 2 
    else 3 end as status'),
    DB::raw('count(NOMINAL_PENGAJUAN) as jumlah')
    ]);

    $query = $query
    ->groupBy(
      DB::raw('case when NOMINAL_PENGAJUAN <= 10000000 then 1
      when NOMINAL_PENGAJUAN > 10000000 and NOMINAL_PENGAJUAN <= 100000000 then 2 
    else 3 end')
    )->get();
    $output = $query->map(function ($data) {
      if ($data->status == 1) $status = "Di bawah 10 Juta";
      if ($data->status == 2) $status = "10 Juta - 100 Juta";
      if ($data->status == 3) $status = "Di atas 100 Juta";

      return [
        'status' => $status,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
    }

    public function seriesJangkaWaktu(){
      $profil = auth()->user()->profil;

      $query = DB::connection(config('database.replica'))
      ->table('peserta_pemodalan_integrasi')
      ->select([// DB::raw("(CASE WHEN profil_peserta.is_verified = 1 THEN 'Terverifikasi' ELSE 'Belum Terverifikasi' END) as status"),
        DB::raw('case when TENOR_PENGAJUAN <= 12 then 1
        when TENOR_PENGAJUAN > 12 and TENOR_PENGAJUAN <= 36 then 2 
      else 3 end as status'),
      DB::raw('count(TENOR_PENGAJUAN) as jumlah')
      ]);

      $query = $query
      ->groupBy(
        DB::raw('case 
        when TENOR_PENGAJUAN <= 12 then 1
        when TENOR_PENGAJUAN > 12 and TENOR_PENGAJUAN <= 36 then 2  
      else 3 end')
      )->get();
      $output = $query->map(function ($data) {
        if ($data->status == 1) $status = "Dibawah 1 Tahun";
        if ($data->status == 2) $status = "1 Tahun - 3 Tahun";
        if ($data->status == 3) $status = "Lebih dari 3 Tahun";

        return [
          'status' => $status,
          'jumlah' => $data->jumlah,
        ];
      });

      return $output;
  }

  // public function status_pengajuan(){
  //   $query = DB::connection(config('database.replica'))
  //     ->table('peserta_pemodalan_integrasi_status')->get();
  //   $data = $query->groupBy('pemodalan_id')->map(function ($q) {
  //     $datas  = $q->where('status', '!=', null)->where('id_status', 1);
  //     if ($datas->count('pemodalan_id') === 1) {
  //         $status = 'Prescreening';
  //     }elseif ($datas->count('pemodalan_id') === 2){
  //       $status = 'Analisa Kredit';
  //     }elseif ($datas->count('pemodalan_id') === 3){
  //       $status = 'Approval';
  //     }elseif ($datas->count('pemodalan_id') === 4){
  //       $status = 'Cetak Dokumen';
  //     }elseif ($datas->count('pemodalan_id') === 5){
  //       $status = 'Disbursement';
  //     }else{
  //       $status = "";
  //     }
  //     return [
  //       'id_pem' => !empty($datas->first()->pemodalan_id) ? $datas->first()->pemodalan_id : '',
  //       'status' => $status,
  //     ];
  //   })
  //   ->values()
  //   ->groupBy('status')
  //   ->collapse();
  //   return $data;
  // }

  public function seriesSkpd(){
    $query = DB::connection(config('database.replica'))
      ->table('peserta_pemodalan_integrasi')
      ->select([
          'ref_skpd.nama',
          DB::raw('COUNT(PESERTA_ID) as jumlah')
      ])
      ->join('profil_peserta','peserta_pemodalan_integrasi.peserta_id','=','profil_peserta.id')
      ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
      ->groupBy('ref_skpd.nama')->get();

      return $query;
  }

  public function status_pengajuan(){
    $query = DB::connection(config('database.replica'))
    ->table('peserta_pemodalan_integrasi_status a')
    ->select([
      'pemodalan_id',
      DB::raw('(select count(pemodalan_id) from PESERTA_PEMODALAN_INTEGRASI_STATUS where status is not null and pemodalan_id = a.pemodalan_id and id_status = 1) as nm_status')
    ])
    ->groupBy('pemodalan_id')->get();
    
    $countD = count($query);
    $jumlah0 = 0;
    $jumlah1 = 0;
    $jumlah2 = 0;
    $jumlah3 = 0;
    $jumlah4 = 0;
    $jumlah5 = 0;
    foreach($query as $key => $entry){
      if($entry->nm_status == 1){
        $jumlah0 = $jumlah0 + 1;
        }else if($entry->nm_status == 2){
            $jumlah1 = $jumlah1 + 1;
          }else if($entry->nm_status == 3){
              $jumlah2 = $jumlah2 + 1;
            }else if($entry->nm_status == 4){
                $jumlah3 = $jumlah3 + 1;
      }else if($entry->nm_status == 5){
          $jumlah4 = $jumlah4 + 1;
        }else{
            $jumlah5 = $jumlah5 + 1;
          }
              // $hasil[$entry->pemodalan_id] = $entry->nm_status;
        }
        
        // $mergr = array_merge($jumlah);
        $nm_status = ["Prescreening","Analisa Kredit","Approval","Cetak Dokumen","Disbursement","Sedang Proses"];
        $jumlahName = [$jumlah0, $jumlah1, $jumlah2, $jumlah3, $jumlah4, $jumlah5];

        $data = [];
        for ($i=0; $i < $countD; $i++) {
          $data[] = [
            'nama_status' => $nm_status[$i],
            'jumlah' => $jumlahName[$i],
          ];
        }
    return $data;

  }
}
