<?php

namespace App\Http\Controllers\Backend;

use Hashids\Hashids;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaIndikator;
use App\Utils\RequestSearchQueryOracle;
use App\Repositories\DashboardVerifikasiRepository;
use App\Http\Resources\PesertaAndProfilUsahaResource;

class DashboardVerifikasiController extends BackendController
{
  /**
   * @var DashboardVerifikasiRepository
   */
  protected $dashboard;

  /**
   * Create a new controller instance.
   *
   * @param \App\Repositories\DashboardVerifikasiRepository $dashboard
   */
  public function __construct(DashboardVerifikasiRepository $dashboard)
  {
    $this->dashboard = $dashboard;
  }

  // statistik
  public function statistikTotalPeserta(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->statistikTotalPeserta($kode_skpd);
    return response()->json($data);
  }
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

    $data = $this->dashboard->statistikPeserta($kode_skpd);
    return response()->json($data);
  }

  // series chart peserta verifikasi
  public function seriesPesertaVerifikasi(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->seriesPesertaVerifikasi($kode_skpd);
    return response()->json($data);
  }

  // double ponsel
  public function duplicatePhone(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->duplicatePhone($kode_skpd);
    return response()->json($data);
  }

  // double email
  public function duplicateEmail(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->duplicateEmail($kode_skpd);
    return response()->json($data);
  }

  // export peserta
  public function exportPesertaVerify(Request $request)
  {
    $skpd = null;
    try {
      $prof = auth()->user()->profil;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $id = $prof ? $prof->id : '';

    $data = $this->dashboard->exportPesertaVerify($kode_skpd);
    return $this->exportExcel(
      $data,
      'data_peserta_verifikasi_' . $id
    );
  }

  // export peserta profil usaha
  public function exportPesertaProfilUsaha(Request $request)
  {
    $skpd = null;
    try {
      $prof = auth()->user()->profil;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $id = $prof ? $prof->id : '';

    $data = $this->dashboard->exportPesertaProfilUsaha($kode_skpd);
    return $this->exportExcel(
      $data,
      'data_peserta_verifikasi_pu' . $id
    );
  }

  // detail double
  public function detailDuplicate($params, Request $request)
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($params);
    $param = collect(json_decode(pack("H*", $decode)));

    if ($param->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    if ($request->get('exportData')) {
      $query = ProfilPeserta::select([
        'profil_peserta.id',
        'profil_peserta.ktp_jakarta',
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.provinsi',
        'profil_peserta.kabupaten',
        'profil_peserta.kecamatan',
        'profil_peserta.kelurahan',
        'profil_peserta.no_rt',
        'profil_peserta.no_rw',
        'profil_peserta.created_at',
        'profil_peserta.active',
        'profil_peserta.is_verified',
        'profil_peserta.is_have_usaha',
        'profil_peserta.skpd_id',
        'ref_skpd.nama as skpd',
        'profil_pendamping.nama as nama_pendamping',
        'profil_pendamping.idphl',
        'ref_kelompok_sasaran.nama as kelompok_sasaran'
      ])
        ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id');

      //hanya tampilkan peserta yang didampingi user tersebut
      if (auth()->user()->isPendamping()) {
        $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
      }

      if (auth()->user()->isKasatpel()) {
        $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
      }

      $query = $query
        ->where('profil_peserta.active', 1)
        ->where('profil_peserta.' . $param['type'], $param['data'])
        ->groupBy([
          'profil_peserta.id',
          'profil_peserta.ktp_jakarta',
          'profil_peserta.nik',
          'profil_peserta.nama',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'profil_peserta.provinsi',
          'profil_peserta.kabupaten',
          'profil_peserta.kecamatan',
          'profil_peserta.kelurahan',
          'profil_peserta.no_rt',
          'profil_peserta.no_rw',
          'profil_peserta.created_at',
          'profil_peserta.active',
          'profil_peserta.is_verified',
          'profil_peserta.is_have_usaha',
          'profil_peserta.skpd_id',
          'ref_skpd.nama',
          'profil_pendamping.nama',
          'profil_pendamping.idphl',
          'ref_kelompok_sasaran.nama'
        ])
        ->orderByRaw(config('database.default') == 'mysql' ? 'profil_peserta.is_have_usaha DESC' : 'profil_peserta.is_have_usaha DESC NULLS LAST');

      $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
      ]);

      $map = $query->get()->map(function ($row) {
        $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";

        return [
          'Nama Lengkap' => "" . $row->nama . " ",
          'NIK' => "" . $row->nik . " ",
          'Alamat' => $row->alamat,
          'RT' => $row->no_rt,
          'RW' => $row->no_rw,
          'Kelurahan' => $row->kelurahan,
          'Kecamatan' => $row->kecamatan,
          'Kabupaten' => $row->kabupaten,
          'Ponsel' => $row->ponsel . " ",
          'Email' => $row->email,
          'Pendidikan' => $row->pendidikan,
          'SKPD' => "" . $row->skpd . " ",
          'Pendamping (IDPHL)' => $row->nama_pendamping . $idphl,
          'Kelompok Sasaran' => $row->kelompok_sasaran
        ];
      });

      return $requestSearchQuery->fastExport($map, 'peserta');
    }


    $query = ProfilPeserta::select([
      'profil_peserta.id',
      'profil_peserta.ktp_jakarta',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.provinsi',
      'profil_peserta.kabupaten',
      'profil_peserta.kecamatan',
      'profil_peserta.kelurahan',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.created_at',
      'profil_peserta.active',
      'profil_peserta.is_verified',
      'profil_peserta.is_have_usaha',
      'profil_peserta.skpd_id',
    ])
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');

    //hanya tampilkan peserta yang didampingi user tersebut
    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
      ->where('profil_peserta.active', 1)
      ->where('profil_peserta.'.$param['type'], $param['data'])
      ->groupBy([
        'profil_peserta.id',
        'profil_peserta.ktp_jakarta',
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.provinsi',
        'profil_peserta.kabupaten',
        'profil_peserta.kecamatan',
        'profil_peserta.kelurahan',
        'profil_peserta.no_rt',
        'profil_peserta.no_rw',
        'profil_peserta.created_at',
        'profil_peserta.active',
        'profil_peserta.is_verified',
        'profil_peserta.is_have_usaha',
        'profil_peserta.skpd_id',
      ])
      ->orderByRaw(config('database.default') == 'mysql' ? 'profil_peserta.is_have_usaha DESC' : 'profil_peserta.is_have_usaha DESC NULLS LAST');

    if ($profil) {
      $request->merge(['req_profil_id' => $profil->id]);
    }

    $request->merge(['params' => $params]);
    $cache_key = ProfilPeserta::CACHE_TAG . '-lihat-have-usaha-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaIndikator::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
      ]);

      $result = $requestSearchQuery->result([]);
      return PesertaAndProfilUsahaResource::collection($result);
    });
    return $data;
  }
}
