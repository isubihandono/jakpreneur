<?php

namespace App\Http\Controllers\Backend;

use App\Models\MonitoringWuib;
use App\Models\PelatihanWUIB;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardMonitoringWuibController extends BackendController
{
    public function statistikTotalWuib(){
        
        $query = MonitoringWuib::select([
            DB::raw('COUNT(id) as jumlah')
        ])->first();
        //return $query->jumlah;
        $data = [
        "total_qris" => (int) $query->jumlah,
        ];
        return response()->json($data);
        
    }

    public function transaksiEventWuib(){
        $skpd_kode = auth()->user()->profil->skpd->kode;
        $query = PelatihanWUIB:: select([
            'ref_skpd.nama',
            'ref_skpd.kode',
            'ref_pelatihan_wuib.id',
            'ref_pelatihan_wuib.nama_pelatihan',
            'ref_pelatihan_wuib.jenis_barang',
            'ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan',
             'ref_pelatihan_wuib.kuota_peserta',
            \DB::RAW("( SELECT count( id ) FROM peserta_pelatihan_wuib WHERE pelatihan_wuib_id = ref_pelatihan_wuib.id AND is_validated = '1' AND pelatihan_wuib_angkatan_id IS NOT NULL ) AS jumlah_peserta")
          ])
          ->join('ref_skpd', 'ref_pelatihan_wuib.nama_penyelenggara','=','ref_skpd.kode')
            ->join('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'ref_pelatihan_wuib.jenis_usaha')
            ->join('ref_bantuan_usaha', 'ref_bantuan_usaha.id', '=', 'ref_pelatihan_wuib.nama_barang')
            ->join('ref_pelatihan_wuib_angkatan', 'ref_pelatihan_wuib_angkatan.pelatihan_wuib_id', '=', 'ref_pelatihan_wuib.id')
            ->where('ref_pelatihan_wuib.active', 1)
            ->where('ref_skpd.kode', $skpd_kode)
            ->groupBy(
                'ref_skpd.nama',
                'ref_skpd.kode',
                'ref_pelatihan_wuib.id',
                'ref_pelatihan_wuib.nama_pelatihan',
                'ref_pelatihan_wuib.jenis_barang',
                'ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan',
                 'ref_pelatihan_wuib.kuota_peserta')
            ->orderBy('ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan', 'DESC')->get();
            
            // return getQueries($query);
            // die();
        return $query;
    }

    public function statistikTotalPesertaWuib(){
        $query = MonitoringWuib::select([
            DB::raw('COUNT(DISTINCT owner_nik) as jumlah')
        ])->first();
        //return $query->jumlah;
        $data = [
        "total_peserta_qris" => (int) $query->jumlah,
        ];
        return response()->json($data);
    }

    public function wuibSudin(){
        $skpd_kode = auth()->user()->profil->skpd->kode;
        $query = \DB::table('ref_pelatihan_wuib')
      ->select([
        \DB::raw('rs.NAMA'),
        \DB::raw('rs.KODE'),
        \DB::raw('(select count(KUOTA_PESERTA) FROM ref_pelatihan_wuib JOIN REF_SKPD ON REF_PELATIHAN_WUIB.NAMA_PENYELENGGARA=rs.KODE ) AS KUOTA'),
        \DB::raw('(SELECT COUNT(PESERTA_PELATIHAN_WUIB.ID) FROM PESERTA_PELATIHAN_WUIB JOIN REF_PELATIHAN_WUIB ON PESERTA_PELATIHAN_WUIB.PELATIHAN_WUIB_ID=REF_PELATIHAN_WUIB.ID where REF_PELATIHAN_WUIB.NAMA_PENYELENGGARA = rs.kode ) AS TOTAL')
      ])->join(\DB::raw('ref_skpd rs'), 'rs.kode', '=', 'ref_pelatihan_wuib.nama_penyelenggara')
        ->where('kode', $skpd_kode)  
      ->groupBy(
            'rs.NAMA',
            'rs.KODE')->get();
            // ->orderBy('ref_pelatihan_wuib.id', 'DESC');
        //   
        // return getQueries($query);
        // die();
          return $query;
    }

    
    public function transaksiQrisSudin(){
        $query = MonitoringWuib::select([
            'ref_skpd.nama',
            DB::raw('SUM(qris_transaction.trx_amount) as jumlah')
        ])
        ->join('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
        ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
        ->groupBy('ref_skpd.nama')
        ->get();

        return $query;
    }

  
}
