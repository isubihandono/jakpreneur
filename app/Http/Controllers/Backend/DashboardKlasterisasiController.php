<?php

namespace App\Http\Controllers\Backend;

use Hashids\Hashids;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Repositories\DashboardKlasterisasiRepository;
use App\Repositories\DashboardKlasterisasiExportRepository;
use App\Repositories\DashboardKlasterisasiDetailRepository;
use App\Models\ProfilPeserta;
use App\Models\PesertaPelatihanWuib;
use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle;
// use App\Http\Resources\RekomendasiPesertaResource;
use App\Http\Resources\DashboardKlasterisasiResource;
// use Yajra\Oci8\Query\OracleBuilder as Builder;
use DB;

class DashboardKlasterisasiController extends BackendController
{
  /**
  * @var DashboardKlasterisasiRepository
  */
  protected $dashboardklasterisasi, $dashboarddetailklasterisasi, $dashboardexportklasterisasi;

  /**
  * Create a new controller instance.
  *
  * @param \App\Repositories\DashboardKlasterisasiRepository $dashboardklasterisasi
  */
  public function __construct(DashboardKlasterisasiRepository $dashboardklasterisasi, DashboardKlasterisasiDetailRepository $dashboarddetailklasterisasi, DashboardKlasterisasiExportRepository $dashboardexportklasterisasi)
  {
    $this->dashboardklasterisasi = $dashboardklasterisasi;
    $this->dashboarddetailklasterisasi = $dashboarddetailklasterisasi;
    $this->dashboardexportklasterisasi = $dashboardexportklasterisasi;
  }

  // statistik
  public function statistikPeserta(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardklasterisasi->statistikPeserta($kode_skpd);
    return response()->json($data);
  }

  /**
  * for dashboardklasterisasi rekomendasi peserta
  * @param Request
  * @return response()
  */
  public function statistikRekomendasiPeserta(Request $request) {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardklasterisasi->statistikRekomendasiPeserta($request);
    return response()->json($data);
  }

  /**
  * for statistikMonitoringWuib
  * @param Request
  * @return response()
  */
  public function statistikklasterisasi(Request $request) {
 $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardklasterisasi->statistikklasterisasi($kode_skpd, $request);
    //var_dump($data);
    return response()->json($data);
  }

  public function statistikklasterisasi2(Request $request) {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardklasterisasi->statistikklasterisasi2($kode_skpd, $request);
    //var_dump($data);
    return response()->json($data);
  }


  /**
  * list data dashborad
  */
  public function listKlasterisasi(Request $request) {
    $profil = auth()->user()->profil;
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }


    $report_name = 'Report Data Monitoring';
    if($request->exportData == 'true'){

      $hashids = new Hashids(base64_encode(config('app.name')), 5);
      $decode = $hashids->decodeHex($request->params);
      $params = collect(json_decode(pack("H*", $decode)));

      $query = ProfilPeserta::select([
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.kk',
        'profil_peserta.alamat',
        'profil_peserta.nama',
        'profil_peserta.ponsel'
      ])
      ->join('v_profil_usaha', 'v_profil_usaha.nik', '=', 'profil_peserta.nik')
      ->Leftjoin('users', 'users.username', '=', 'profil_peserta.nik')
      ->Leftjoin('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
      ->Leftjoin('users_qris', 'users_qris.identification_number', '=', 'profil_peserta.nik')
      ->Leftjoin('users_profil_usaha', 'users.id', '=', 'users_profil_usaha.user_id')
      ->Leftjoin('ptsp_perizinan_nib', 'ptsp_perizinan_nib.nik', '=', 'profil_peserta.nik')
      ->Leftjoin('link_pemasaran_usaha', 'link_pemasaran_usaha.profil_usaha_id', '=', 'users_profil_usaha.id');
       $query = $query;
        
      if($request->has('status')){

        if($request['status'] == 'mapan'){
          $query = $query->groupBy(
            'profil_peserta.nik',
            'profil_peserta.email',
            'profil_peserta.kk',
            'profil_peserta.nama',
            'profil_peserta.ponsel',
            'users_qris.verified',
            'link_pemasaran_usaha.url',
            'users_profil_usaha.website_utama')
          ->where('peserta_perizinan.jenis_perizinan_id', '!=', null)
          ->where('ptsp_perizinan_nib.nib', '!=', null)
          ->where('users_qris.verified', '!=', null)
          ->where('link_pemasaran_usaha.url', '!=', null)
          ->where('users_profil_usaha.website_utama', '!=', null);
          
          $report_name = $report_name.' - Sudah Punya Usaha';
      }

      if($request['status'] == 'menengah'){
        $query = $query->groupBy(
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.kk',
          'profil_peserta.nama',
          'profil_peserta.ponsel',
          'users_qris.verified',
          'link_pemasaran_usaha.url')
        ->where('ptsp_perizinan_nib.nib', '!=', null)
        ->where('users_qris.verified', '!=', null)
        ->where('link_pemasaran_usaha.url', '!=', null);
        $report_name = $report_name.' - Sudah Punya Usaha';
      }

      if($request['status'] == 'pemula'){
        $query = $query->groupBy(
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.kk',
          'profil_peserta.nama',
          'profil_peserta.ponsel'
        );
        $report_name = $report_name.' - Sudah Punya Usaha & Sudah Verifikasi';
      }


      }
      //  $query = $query->where('profil_peserta.nik',3174106808760011);
      // $query = $query->orderBy('wuib_bantuan_usaha.nominal', 'ASC');
      $query = $query->groupBy(
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.kk',
        'profil_peserta.alamat',
        'profil_peserta.nama',
        'profil_peserta.ponsel'
      );
     
        $mapping = $query->get()->map(function ($row) {
        $rekomendasi = "";
        $index = 1;
        if ($row->website_utama != NULL) {
          $statProfilUsaha = 'MAPAN';
        } else if ($row->website_utama == '1') {
          $statProfilUsaha = 'MENENGAH';
        } else if ($row->website_utama == '') {
          $statProfilUsaha = 'PEMULA';
        }

       

      return [
        'NIK' => $row->nik,
        'Nama Peserta' => $row->nama,
        'Alamat' => $row->alamat,
        'email' => $row->email,
        'Ponsel' => $row->ponsel,

      ];

      });

      return $this->exportExcel(
        $mapping,$report_name
      );


    }else{
      $query = ProfilPeserta::select([
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.kk',
        'profil_peserta.alamat',
        'profil_peserta.nama',
        'profil_peserta.ponsel'
      ])
      ->join('v_profil_usaha', 'v_profil_usaha.nik', '=', 'profil_peserta.nik')
      ->Leftjoin('users', 'users.username', '=', 'profil_peserta.nik')
      ->Leftjoin('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
      ->Leftjoin('users_qris', 'users_qris.identification_number', '=', 'profil_peserta.nik')
      ->Leftjoin('users_profil_usaha', 'users.id', '=', 'users_profil_usaha.user_id')
      ->Leftjoin('ptsp_perizinan_nib', 'ptsp_perizinan_nib.nik', '=', 'profil_peserta.nik')
      ->Leftjoin('link_pemasaran_usaha', 'link_pemasaran_usaha.profil_usaha_id', '=', 'users_profil_usaha.id');

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
        }
      }

      if (auth()->user()->isKasatpel()) {
        $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
      }

      if($request->has('status')){

        if($request['status'] == 'mapan'){
          $query = $query->groupBy(
            'profil_peserta.nik',
            'profil_peserta.email',
            'profil_peserta.kk',
            'profil_peserta.nama',
            'profil_peserta.ponsel',
            'users_qris.verified',
            'link_pemasaran_usaha.url',
            'users_profil_usaha.website_utama'
            )
            ->where('peserta_perizinan.jenis_perizinan_id', '!=', null)
            ->where('ptsp_perizinan_nib.nib', '!=', null)
            ->where('users_qris.verified', '!=', null)
            ->where('link_pemasaran_usaha.url', '!=', null)
            ->where('users_profil_usaha.website_utama', '!=', null);
            $report_name = $report_name.' - Sudah Punya Usaha';
      }

      if($request['status'] == 'menengah'){
        $query = $query->groupBy(
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.kk',
          'profil_peserta.nama',
          'profil_peserta.ponsel',
          'users_qris.verified',
          'link_pemasaran_usaha.url')
          ->where('peserta_perizinan.jenis_perizinan_id', '!=', null)
          ->where('ptsp_perizinan_nib.nib', '!=', null)
          ->where('users_qris.verified', '!=', null)
          ->where('link_pemasaran_usaha.url', '!=', null);
            $report_name = $report_name.' - Sudah Punya Usaha';
      }

      if($request['status'] == 'pemula'){
        $query = $query->groupBy(
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.kk',
          'profil_peserta.nama',
          'profil_peserta.ponsel'
        );
        $report_name = $report_name.' - Sudah Punya Usaha & Sudah Verifikasi';
      }


      }

      $query = $query->groupBy(
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.kk',
        'profil_peserta.alamat',
        'profil_peserta.nama',
        'profil_peserta.ponsel'
      );


     $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
      'users.username',
      'link_pemasaran_usaha.url',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',

    ]);


    $data = $requestSearchQuery->result([
      'users.username',
      'link_pemasaran_usaha.url',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',
    ]);


      return DashboardKlasterisasiResource::collection($data);

    }


  }


      }



