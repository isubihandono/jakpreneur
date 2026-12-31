<?php

namespace App\Http\Controllers\Backend;

use Hashids\Hashids;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Repositories\DashboardMonitoringWuibRepository;
use App\Repositories\DashboardMonitoringWuibExportRepository;
use App\Repositories\DashboardMonitoringWuibDetailRepository;
use App\Models\ProfilPeserta;
use App\Models\Skpd;
use App\Models\PesertaPelatihanWuib;
use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle;
use App\Http\Resources\RekomendasiPesertaResource;
use App\Http\Resources\RekomendasiMonitorWuibResource;
// use Yajra\Oci8\Query\OracleBuilder as Builder;

class DashboardWuibMonitoringController extends BackendController
{
  /**
  * @var DashboardMonitoringWuibRepository
  */
  protected $dashboardwuib, $dashboardDetails, $dashboardExport;

  /**
  * Create a new controller instance.
  *
  * @param \App\Repositories\DashboardMonitoringWuibRepository $dashboardwuib
  */
  public function __construct(DashboardMonitoringWuibRepository $dashboardwuib, DashboardMonitoringWuibDetailRepository $dashboardDetails, DashboardMonitoringWuibExportRepository $dashboardExport)
  {
    $this->dashboardwuib = $dashboardwuib;
    $this->dashboardDetails = $dashboardDetails;
    $this->dashboardExport = $dashboardExport;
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

    $data = $this->dashboardwuib->statistikPeserta($kode_skpd);
    return response()->json($data);
  }

  /**
  * for dashboardwuib rekomendasi peserta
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

    $data = $this->dashboardwuib->statistikRekomendasiPeserta($request);
    return response()->json($data);
  }

  /**
  * for statistikMonitoringWuib
  * @param Request
  * @return response()
  */
  public function statistikMonitoringWuib(Request $request) {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardwuib->statistikMonitoringWuib($kode_skpd, $request);
    //var_dump($data);
    return response()->json($data);
  }

  public function statistikMonitoringWuib2(Request $request) {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardwuib->statistikMonitoringWuib2($kode_skpd, $request);
    //var_dump($data);
    return response()->json($data);
  }


  /**
  * list data dashborad
  */
  public function listMonitoringWuib(Request $request) {

    $profil = auth()->user()->profil;
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }


    $report_name = 'Report Data Monitoring WUIB';
    if($request->exportData == 'true'){

      $hashids = new Hashids(base64_encode(config('app.name')), 5);
      $decode = $hashids->decodeHex($request->params);
      $params = collect(json_decode(pack("H*", $decode)));

      $query = PesertaPelatihanWuib::select([
        'peserta_pelatihan_wuib.nik',
        'peserta_pelatihan_wuib.nama',
        \DB::RAW("(SELECT nama from ref_skpd where id=profil_peserta.skpd_id) as skpd"),
        'peserta_pelatihan_wuib.alamat',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'peserta_pelatihan_wuib.ponsel',
        \DB::RAW("CASE WHEN profil_peserta.jenis_kelamin = '1' Then 'Pria' Else 'Wanita' End as jenis_kelamin"),
        'profil_peserta.STATUS_KELUARGA',
        'ref_pelatihan_wuib_angkatan.nama as nama_pelatihan',
        \DB::RAW("TO_CHAR(REF_PELATIHAN_WUIB_ANGKATAN.TANGGAL_MULAI_PELATIHAN, 'YYYY-MM-DD') AS TGL_MULAI_PELATIHAN"),
        \DB::RAW("(SELECT nama from ref_skpd where kode=ref_pelatihan_wuib.nama_penyelenggara and tahun_aktif='2023') as penyelenggara_pelatihan"),
        \DB::RAW("'' as tgl_bast"),
        // \DB::RAW("'' as no_bast"),
        'peserta_pelatihan_wuib.nomor_bast',
        'ref_bantuan_usaha.nama_barang',
        'ref_bantuan_usaha.nominal',
        'peserta_pelatihan_wuib.is_cetak_bast',
        'profil_kasatpel.nama as kasatpel',
        'profil_pendamping.nama as pendamping',
        ])
        ->leftJoin('ref_pelatihan_wuib', 'peserta_pelatihan_wuib.pelatihan_wuib_id','=','ref_pelatihan_wuib.id')
        ->Join('profil_peserta', 'peserta_pelatihan_wuib.nik','=','profil_peserta.nik')
        ->leftJoin('ref_pelatihan_wuib_angkatan', 'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id','=','ref_pelatihan_wuib_angkatan.id')
        ->Join('ref_bantuan_usaha', 'ref_bantuan_usaha.id','=','ref_pelatihan_wuib.nama_barang')
        ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id','=','profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id','=','peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id','=','profil_pendamping.kasatpel_id')
        ->where('peserta_pelatihan_wuib.is_validated', 1);

        if (!empty($kode_skpd)) {
          $skpd_ids = $this->mappingSkpd($kode_skpd);
          if (!auth()->user()->isAdminUmkm()) {
            $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
          }
        }

        if ($request->skpd != 'all') {
          $skpd_ids = $this->mappingSkpd($request->skpd);
          $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
        }

        if (!empty($request->sudin)) {
          $skpd_ids = $this->mappingSkpd($request->sudin);
          $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
        }

        if($request['status'] != ''){

          if($request['status'] == 'satu'){
            $query = $query->where('peserta_pelatihan_wuib.is_validated',1);
            $report_name = $report_name.' - Sudah Punya Usaha';
          }

          if($request['status'] == 'dua'){
            $query = $query->where('peserta_pelatihan_wuib.is_kasatpel',1);
            $report_name = $report_name.' - Sudah Punya Usaha';
          }

          if($request['status'] == 'tiga'){
            $query = $query->where('peserta_pelatihan_wuib.is_absen',9);
            $report_name = $report_name.' - Sudah Punya Usaha & Sudah Verifikasi';
          }

          if($request['status'] == 'empat'){
            $query = $query->where('peserta_pelatihan_wuib.is_cetak_bast', '>', 0)
            ->where('peserta_pelatihan_wuib.nomor_bast','!=', null);
            $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
          }

          if($request['status'] == 'lima'){
            $query = $query->whereHas('peserta_monitoring');
            $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
          }


          if($request['status'] == 'enam'){
            $query = $query->where('peserta_pelatihan_wuib.is_cetak_bast','>',0)
            ->where('peserta_pelatihan_wuib.nomor_bast', '!=', null)
            ->whereRaw('PESERTA_PELATIHAN_WUIB.id NOT IN ( SELECT PESERTA_BANTUAN_USAHA_ID FROM MONITORING_BANTUAN_USAHA )');
            $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
          }

          if($request['status'] == 'tujuh'){
            $query = $query->whereRaw('PESERTA_PELATIHAN_WUIB.id IN ( SELECT PESERTA_BANTUAN_USAHA_ID FROM MONITORING_BANTUAN_USAHA where status_barang=1)');
            // $query = $query->where('monitoring_bantuan_usaha.status_barang',1);
            $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
          }

          if($request['status'] == 'delapan'){
            $query = $query->whereRaw('PESERTA_PELATIHAN_WUIB.id IN ( SELECT PESERTA_BANTUAN_USAHA_ID FROM MONITORING_BANTUAN_USAHA where status_barang=2)');
            // $query = $query->where('monitoring_bantuan_usaha.status_barang',0);
            $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
          }


        }
        $query = $query->orderBy('peserta_pelatihan_wuib.id');

        $mapping = $query->get()->map(function ($row) {
          $rekomendasi = "";
          $index = 1;
          if($row->is_cetak_bast > '0'){
            $status_rekomendasi = "SUDAH MONITORING";
          }else{
            $status_rekomendasi = "BELUM MONITORING";
          }

          return [
            'NIK' => $row->nik,
            'Nama Peserta' => $row->nama,
            'Jenis Kelamin' => $row->jenis_kelamin,
            'Status Keluarga' => $row->status_keluarga,
            'SKPD' => $row->skpd,
            'Alamat' => $row->alamat,
            'Kecamatan' => $row->kecamatan,
            'Kabupaten' => $row->kabupaten,
            'Ponsel' => $row->ponsel,
            'Kasatpel' => $row->kasatpel,
            'Pendamping' => $row->pendamping,
            'Nama Pelatihan' => $row->nama_pelatihan,
            'Tanggal Mulai Pelatihan' => $row->tgl_mulai_pelatihan,
            // 'Hasil Rekomendasi' => $row->nama_pelatihan,
            'Penyelenggara' => $row->penyelenggara_pelatihan,
            'Tanggal BAST' => $row->tgl_bast,
            'No Bast' => $row->nomor_bast,
            'Nama Barang' => $row->nama_barang,
            'Nominal' => number_format($row->nominal,2),
            'Status' => $status_rekomendasi,
          ];

        });

        return $this->exportExcel(
          $mapping,$report_name
        );


      }else{
        $query = PesertaPelatihanWuib::select([
          'peserta_pelatihan_wuib.nik as nik',
          'peserta_pelatihan_wuib.nama',
          \DB::RAW("(SELECT nama from ref_skpd where id=profil_peserta.skpd_id) as skpd"),
          'peserta_pelatihan_wuib.alamat',
          'profil_peserta.kecamatan',
          'profil_peserta.kabupaten',
          'peserta_pelatihan_wuib.ponsel',
          'ref_pelatihan_wuib_angkatan.nama as nama_pelatihan',
          \DB::RAW("TO_CHAR(REF_PELATIHAN_WUIB_ANGKATAN.TANGGAL_MULAI_PELATIHAN, 'YYYY-MM-DD') AS TGL_MULAI_PELATIHAN"),
          \DB::RAW("(SELECT nama from ref_skpd where kode=ref_pelatihan_wuib.nama_penyelenggara and tahun_aktif='2023') as penyelenggara_pelatihan"),
          \DB::RAW("'' as tgl_bast"),
          'peserta_pelatihan_wuib.nomor_bast',
          'ref_bantuan_usaha.nama_barang',
          'ref_bantuan_usaha.nominal',
          'peserta_pelatihan_wuib.is_cetak_bast',
          'profil_kasatpel.nama as kasatpel',
          'profil_pendamping.nama as pendamping',
          'profil_kasatpel.kecamatan_id as kecamatan_id'
          ])
          ->leftJoin('ref_pelatihan_wuib', 'peserta_pelatihan_wuib.pelatihan_wuib_id','=','ref_pelatihan_wuib.id')
          ->leftJoin('profil_peserta', 'peserta_pelatihan_wuib.nik','=','profil_peserta.nik')
          ->leftJoin('ref_pelatihan_wuib_angkatan', 'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id','=','ref_pelatihan_wuib_angkatan.id')
          ->leftJoin('ref_bantuan_usaha', 'ref_bantuan_usaha.id','=','ref_pelatihan_wuib.nama_barang')
          ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id','=','profil_peserta.id')
          ->leftJoin('profil_pendamping', 'profil_pendamping.id','=','peserta_kelompok_sasaran.pendamping_id')
          ->leftJoin('profil_kasatpel', 'profil_kasatpel.id','=','profil_pendamping.kasatpel_id')
          // ->leftJoin('ref_kecamatan', 'ref_kecamatan.id','=','profil_kasatpel.kecamatan_id')
          ->where('peserta_pelatihan_wuib.is_validated', 1);

          if (!empty($kode_skpd)) {
            $skpd_ids = $this->mappingSkpd($kode_skpd);
            if (!auth()->user()->isAdminUmkm()) {
              $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
            }
          }

          if ($request->skpd != 'all') {
            $skpd_ids = $this->mappingSkpd($request->skpd);
            $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
          }

          if (!empty($request->sudin)) {
            $skpd_ids = $this->mappingSkpd($request->sudin);
            $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
          }

          if($request->has('status')){

            if($request['status'] == 'satu'){
              $query = $query->where('peserta_pelatihan_wuib.is_validated',1);
              $report_name = $report_name.' - Sudah Punya Usaha';
            }

            if($request['status'] == 'dua'){
              $query = $query->where('peserta_pelatihan_wuib.is_kasatpel',1);
              $report_name = $report_name.' - Sudah Punya Usaha';
            }

            if($request['status'] == 'tiga'){
              $query = $query->where('peserta_pelatihan_wuib.is_absen',9);
              $report_name = $report_name.' - Sudah Punya Usaha & Sudah Verifikasi';
            }

            if($request['status'] == 'empat'){
              $query = $query->where('peserta_pelatihan_wuib.nomor_bast','!=', null)
              ->where('peserta_pelatihan_wuib.is_cetak_bast', '>', 0);
              $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
            }

            if($request['status'] == 'lima'){
              $query = $query->whereHas('peserta_monitoring');
              $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
            }

            if($request['status'] == 'enam'){
              $query = $query->where('peserta_pelatihan_wuib.is_cetak_bast','>',0)
              ->where('peserta_pelatihan_wuib.nomor_bast', '!=', null)
              ->whereRaw('PESERTA_PELATIHAN_WUIB.id NOT IN ( SELECT PESERTA_BANTUAN_USAHA_ID FROM MONITORING_BANTUAN_USAHA )');
              $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
            }

            if($request['status'] == 'tujuh'){
              $query = $query->whereRaw('PESERTA_PELATIHAN_WUIB.id IN ( SELECT PESERTA_BANTUAN_USAHA_ID FROM MONITORING_BANTUAN_USAHA where status_barang=1)');
              // $query = $query->where('monitoring_bantuan_usaha.status_barang',1);
              $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
            }

            if($request['status'] == 'delapan'){
              $query = $query->whereRaw('PESERTA_PELATIHAN_WUIB.id IN ( SELECT PESERTA_BANTUAN_USAHA_ID FROM MONITORING_BANTUAN_USAHA where status_barang=2)');
              // $query = $query->where('monitoring_bantuan_usaha.status_barang',0);
              $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
            }


          }
          //  $query = $query->where('profil_peserta.nik',3174106808760011);
          // $query = $query->orderBy('wuib_bantuan_usaha.nominal', 'ASC');
          $query = $query->orderBy('peserta_pelatihan_wuib.is_cetak_bast', 'DESC');

          $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
            'peserta_pelatihan_wuib.nik',
            'peserta_pelatihan_wuib.nama',
            'peserta_pelatihan_wuib.alamat',
            'profil_peserta.kecamatan',
            'profil_peserta.kabupaten',
            'peserta_pelatihan_wuib.ponsel',
            'peserta_pelatihan_wuib.is_cetak_bast',

          ]);


          $data = $requestSearchQuery->result([
            'peserta_pelatihan_wuib.nik',
            'peserta_pelatihan_wuib.nama',
            'peserta_pelatihan_wuib.alamat',
            'profil_peserta.kecamatan',
            'profil_peserta.kabupaten',
            'peserta_pelatihan_wuib.is_cetak_bast',
          ]);


          return RekomendasiMonitorWuibResource::collection($data);

        }


      }





      /**
      * export list data dashborad verifikasi
      */
      public function exportListMonitoringWuib(Request $request) {
        $profil = auth()->user()->profil;
        $skpd = optional(auth()->user()->profil)->skpd;
        if ($skpd) {
          $kode_skpd = $skpd->kode;
        }

        $query = ProfilPeserta::with('user.rekomendasiPeserta')
        ->select([
          'profil_peserta.nik',
          'profil_peserta.nama',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'users_profil_usaha.id as id_profil_usaha',
          'users_profil_usaha.verifikasi',
          'users_profil_usaha.created_at',
          'users_profil_usaha.updated_at',
          'ref_skpd.nama as nama_skpd',
          'profil_pendamping.nama as nama_pendamping',
          'rekomendasi_pelatihan.nama_pelatihan as nama_rekomendasi',
          ])
          ->where('profil_peserta.active', '1')
          ->where('users.profil_type', 'App\Models\ProfilPeserta')
          ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
          ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
          ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
          ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
          ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
          ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id');

          if (!empty($kode_skpd)) {
            $skpd_ids = $this->mappingSkpd($kode_skpd);
            if (!auth()->user()->isAdminUmkm()) {
              $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
            }
          }

          $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
          ->where('ref_kelompok_sasaran.active', 1);
          //dd(getQueries($query));

          $requestSearchQuery = new RequestSearchQuery($request, $query);
          $mapping = $query->get()->map(function ($row) {
            $rekomendasi = "";
            $index = 1;
            if(!empty($row->user->rekomendasiPeserta)){
              foreach($row->user->rekomendasiPeserta as $rekomendasiPeserta) {
                $rekomendasi .= "{$index}. {$rekomendasiPeserta->nama_pelatihan} ";
                $index++;
              }
              $status_rekomendasi = "SUDAH";
            }else{
              $status_rekomendasi = "BELUM";
            }


            return [
              'NIK' => $row->nik,
              'Nama Peserta' => $row->nama,
              'Telepon Peserta' => $row->ponsel,
              'Punya usaha' => $row->id_profil_usaha ? 'SUDAH' : "BELUM",
              'Terverifikasi' => $row->verifikasi ? 'SUDAH' : "BELUM",
              'Rekomendasi' => $status_rekomendasi,
              'Hasil Rekomendasi' => $rekomendasi,
              'Alamat Peserta' => $row->alamat,
              'Nama SKPD' => $row->nama_skpd,
              'Nama Pendamping' => $row->nama_pendamping,
            ];



          });
          return $requestSearchQuery->fastExport($mapping, 'Report Data Reaktivasi');
        }

        // SKPD STATISTIK
        public function MonitorTotalSudin(){
          $query = \DB::table('peserta_pelatihan_wuib')->select([
            'peserta_pelatihan_wuib.nik as nik',
            'ref_kecamatan.nama as kec_nama',
            'profil_peserta.skpd_id as skpdId',
            'ref_skpd.nama as nama_skpd',
            'ref_skpd.kode as kode_skpd',
            'peserta_pelatihan_wuib.is_kasatpel as is_kasatpel',
            ])
            ->join('users', 'users.username', '=', 'peserta_pelatihan_wuib.nik')
            ->join('profil_peserta', 'profil_peserta.nik', '=', 'peserta_pelatihan_wuib.nik')
            ->join('pilih_wilayah_pendamping', 'pilih_wilayah_pendamping.user_id', '=', 'users.id')
            ->join('ref_kecamatan', 'ref_kecamatan.id', '=', 'pilih_wilayah_pendamping.kecamatan_id')
            ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

            if (auth()->user()->isAdminSkpd()) {
              $skpd = auth()->user()->profil->skpd->kode;
              $skpd_ids = $this->mappingSkpd($skpd);
              $query = $query->whereIn('ref_skpd.id', $skpd_ids);
            }

            $result = $query->get()
            ->groupBy('kec_nama')->map(function ($dt){
              return [
                'nama_kecamatan' => $dt->first()->kec_nama,
                'mengikuti_pelatihan' => 0,
                'penerima_bantuan' => 0,
                'jumlah' => count($dt)
              ];
            })->values();

            return $result;
          }


          public function filterSudin(Request $request) {
            if ($request->skpd != 'all') {
              $skpd = Skpd::where('kode', $request->skpd)->latest()->first();
              $sudin = Skpd::where('id_induk', $skpd->id)->get();

              $data = $sudin->map(function ($q) {
                return [
                  'nama' => $q->nama,
                  'kode' => $q->kode
                ];
              });
              return $data;
            }

          }


        }



