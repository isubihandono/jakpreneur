<?php

namespace App\Http\Controllers\Backend;

use App\Models\PasarJaya;
use App\Models\LinkPemasaraUsaha;
use App\Models\Skpd;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;
use App\Models\PesertaTahapan;
use App\Models\PesertaIndikator;
use App\Models\PesertaPelatihan;
use App\Models\PesertaProfilUsaha;
use App\Models\RekrutmenPendaftar;
use App\Models\PesertaIndikatorPra;
use App\Models\PesertaKelompokSasaran;
use App\Repositories\DashboardRepository;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Utils\RequestSearchQueryOracle;
use DB;

class DashboardController extends BackendController
{
  /**
   * @var DashboardRepository
   */
  protected $dashboard;

  /**
   * Create a new controller instance.
   *
   * @param \App\Repositories\DashboardRepository $dashboard
   */
  public function __construct(DashboardRepository $dashboard)
  {
    $this->dashboard = $dashboard;
  }

  public function targetPesertaBySkpdTahun($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->getTargetPesertaBySkpdTahun($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function byTahapan()
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->seriesByTahapan($kode_skpd);
    return response()->json($data);
  }

  public function byTahun($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $kode = [];
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $kode['req_skpd_ids'] = $skpd_ids;
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $kode['req_kasatpel_id'] =  $kasatpel_id;
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $kode['req_pendamping_id'] =  $pendamping_id;
      }
    }
    $tags = [ProfilPeserta::CACHE_TAG, PesertaTahapan::CACHE_TAG, PesertaPelatihan::CACHE_TAG];
    $cache_key = ProfilPeserta::CACHE_TAG . '-sertahun-' . $tahun . md5(json_encode($kode));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $result = $this->dashboard->seriesByTahun($kode_skpd, $tahun);
      return $result;
    });
    return response()->json($data);
  }

  public function byTahapanTahun($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->seriesByTahapanTahun($kode_skpd, $tahun);
    return response()->json($data);
  }

  // Realisasi Tahapan
  public function byTahapanV2($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->seriesByTahapanV2($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function byTahapanV3($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $kode = [];
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $kode['req_skpd_ids'] = $skpd_ids;
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $kode['req_kasatpel_id'] =  $kasatpel_id;
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $kode['req_pendamping_id'] =  $pendamping_id;
      }
    }
    $tags = [ProfilPeserta::CACHE_TAG, Tahapan::CACHE_TAG, PesertaTahapan::CACHE_TAG];
    $cache_key = ProfilPeserta::CACHE_TAG . '-tahapv3-' . $tahun . md5(json_encode($kode));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $result = $this->dashboard->seriesByTahapanV3($kode_skpd, $tahun);
      return $result;
    });
    return response()->json($data);
  }

  public function byRealisasi($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->seriesByRealisasi($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function byRealisasiV2($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $kode = [];
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $kode['req_skpd_ids'] = $skpd_ids;
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $kode['req_kasatpel_id'] =  $kasatpel_id;
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $kode['req_pendamping_id'] =  $pendamping_id;
      }
    }
    $tags = [ProfilPeserta::CACHE_TAG, Tahapan::CACHE_TAG, PesertaTahapan::CACHE_TAG];
    $cache_key = ProfilPeserta::CACHE_TAG . '-realv2-' . $tahun . md5(json_encode($kode));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $result = $this->dashboard->seriesByRealisasiV2($kode_skpd, $tahun);
      return $result;
    });
    return response()->json($data);
  }

  public function byKelompokSasaran()
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->seriesByKelompokSasaran($kode_skpd);
    return response()->json($data);
  }

  public function byKelompokSasaranTahun($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $kode = [];
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $kode['req_skpd_ids'] = $skpd_ids;
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $kode['req_kasatpel_id'] =  $kasatpel_id;
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $kode['req_pendamping_id'] =  $pendamping_id;
      }
    }
    $tags = [PesertaKelompokSasaran::CACHE_TAG, Tahapan::CACHE_TAG, PesertaTahapan::CACHE_TAG, PesertaPelatihan::CACHE_TAG];
    $cache_key = ProfilPeserta::CACHE_TAG . '-kelsas-' . $tahun . md5(json_encode($kode));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $result = $this->dashboard->seriesByKelompokSasaranTahun($kode_skpd, $tahun);
      return $result;
    });
    return response()->json($data);
  }

  public function bySkpd($limit = 10)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->seriesBySkpd($kode_skpd, $limit);
    return response()->json($data);
  }

  public function bySkpdTahun($limit = 10, $tahun = '')
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $kode['kode_skpd'] = $kode_skpd;
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $kode['req_skpd_ids'] = $skpd_ids;
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $kode['req_kasatpel_id'] =  $kasatpel_id;
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $kode['req_pendamping_id'] =  $pendamping_id;
      }
    }
    $tags = [ProfilPeserta::CACHE_TAG, Tahapan::CACHE_TAG, PesertaTahapan::CACHE_TAG, PesertaPelatihan::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG];
    $cache_key = ProfilPeserta::CACHE_TAG . '-skpdtahun-' . $tahun . md5(json_encode($kode));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd, $limit) {
    $result = $this->dashboard->seriesBySkpdTahun($kode_skpd, $limit, $tahun);
     // dd($result);
      return $result;
    });
    return response()->json($data);
  }

  public function byUkpd($skpd)
  {
    $data = $this->dashboard->byUkpd($skpd);
    return response()->json($data);
  }

  public function byUkpdTahun($skpd, $tahun = '')
  {
    $data = $this->dashboard->byUkpdTahun($skpd, $tahun);
    return response()->json($data);
  }

  public function byGender()
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->seriesByGender($kode_skpd);
    return response()->json($data);
  }

  public function byGenderTahun($tahun = '')
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->seriesByGenderTahun($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function byProfilUsaha($filter, Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }


    cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }

    $kode_skpd = $skpd ? $skpd->kode : '';
    $result = $this->dashboard->seriesProfilUsaha($kode_skpd, $filter);

    return response()->json($result);

  }


  public function pivotSkpdTahun($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $kode = [];
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $kode['req_skpd_ids'] = $skpd_ids;
      }
    }

    $tags = [ProfilPeserta::CACHE_TAG, Tahapan::CACHE_TAG, PesertaTahapan::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG, PesertaPelatihan::CACHE_TAG];
    $cache_key = ProfilPeserta::CACHE_TAG . '-pivskpdtahun-' . $tahun . md5(json_encode($kode));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $result = $this->dashboard->pivotSkpdTahun($kode_skpd, $tahun);
      return $result;
    });
    return response()->json($data);
  }

  public function pivotProfilUsaha($filter, Request $request)
  {
    cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $tahun = 'all';

    $tags = [ProfilPeserta::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG];
    $cache_key = PesertaProfilUsaha::CACHE_TAG . $kode_skpd . '-ppupivot-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd, $tahun, $filter) {
      $result = $this->dashboard->pivotProfilUsaha($kode_skpd, $tahun, $filter);
     // dd($result);
      return $result;
    });

    // $data = $this->dashboard->pivotProfilUsaha($kode_skpd);
    return response()->json($data);
  }

  // public function pivotUkpd($skpd)
  // {
  //   $data = $this->dashboard->pivotUkpd($skpd);
  //   return response()->json($data);
  // }

  public function pivotUkpdTahun($skpd, $tahun)
  {
    $data = $this->dashboard->pivotUkpdTahun($skpd, $tahun);
    return response()->json($data);
  }

  // public function pivotWilayah($jenis = 'prop', Request $request)
  // {
  //   $skpd = null;
  //   try {
  //     $skpd = auth()->user()->profil->skpd;
  //   } catch (\Throwable $th) {
  //     //throw $th;
  //   }
  //   $kode_skpd = $skpd ? $skpd->kode : '';
  //   $filter = $request->get('filter');
  //   $data = $this->dashboard->pivotWilayah($kode_skpd, $jenis, $filter);
  //   return response()->json($data);
  // }

  public function pivotWilayahTahun($jenis = 'prop', $tahun = '', Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $filter = $request->get('filter');
    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }
    $tags = [ProfilPeserta::CACHE_TAG, PesertaPraPkt::CACHE_TAG, PesertaTahapan::CACHE_TAG, PesertaPelatihan::CACHE_TAG];
    $cache_key = ProfilPeserta::CACHE_TAG . '-pivotwiltahun-' . $jenis . $tahun . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($jenis, $filter, $tahun, $kode_skpd) {
      $result = $this->dashboard->pivotWilayahTahun($kode_skpd, $jenis, $filter, $tahun);
      return $result;
    });
    return response()->json($data);
  }

  /*
    Pivot realisasi
  */
  public function pivotWilayahRealisasi($jenis = 'prop', $tahun = '', Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $filter = $request->get('filter');
    $data = $this->dashboard->pivotWilayahRealisasi($kode_skpd, $jenis, $filter, $tahun);
    return response()->json($data);
  }

  public function pivotUkpdRealisasi($skpd, $tahun)
  {
    $data = $this->dashboard->pivotUkpdRealisasi($skpd, $tahun);
    return response()->json($data);
  }

  public function pivotSkpdRealisasi($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboard->pivotSkpdRealisasi($kode_skpd, $tahun);
    return response()->json($data);
  }
  /*
    End Pivot realisasi
  */

  public function tahapan()
  {
    $data = $this->dashboard->getTahapan();
    return response()->json($data);
  }

  public function kelompokSasaran()
  {
    $data = $this->dashboard->getKelompokSasaran();
    return response()->json($data);
  }
  public function tahapanKelompokSasaran($kelompok_sasaran)
  {
    $data = $this->dashboard->getTahapanKelompokSasaran($kelompok_sasaran);
    return response()->json($data);
  }

  public function byIndikatorKeberhasilanOmset(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }
    $tags = [PesertaIndikator::CACHE_TAG];
    $tahun = $request->tahun;
    if ($tahun == "2018" || $tahun == "all") {
      $tags = [PesertaIndikator::CACHE_TAG, PesertaIndikatorPra::CACHE_TAG];
    }
    $cache_key = PesertaIndikator::CACHE_TAG . $tahun . '-indkebomset-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd) {
      $result = $this->dashboard->getIndikatorKeberhasilanOmset($kode_skpd, $request->tahun);
      return $result;
    });
    return response()->json($data);
  }



  public function byCloseLoopTrx(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }
    $tags = [PasarJaya::CACHE_TAG];
    $tahun = $request->tahun;
    if ($tahun == "2018" || $tahun == "all") {
      $tags = [PasarJaya::CACHE_TAG];
    }
    $cache_key = PasarJaya::CACHE_TAG . $tahun . '-clslptrx-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd) {
      $result = $this->dashboard->getCloseLoopTrx($kode_skpd, $request->tahun);
      return $result;
    });
    // dd($data);
    return response()->json($data);
  }

  // Omset Eorder START

  public function byIndikatorKeberhasilanOmsetEorder(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }
    $tags = [PesertaIndikator::CACHE_TAG];
    $tahun = $request->tahun;
    if ($tahun == "2018" || $tahun == "all") {
      $tags = [PesertaIndikator::CACHE_TAG, PesertaIndikatorPra::CACHE_TAG];
    }
    $cache_key = PesertaIndikator::CACHE_TAG . $tahun . '-indkebomseteor-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd) {
      $result = $this->dashboard->getIndikatorKeberhasilanOmsetEorder($kode_skpd, $request->tahun);
      return $result;
    });
    return response()->json($data);
  }
  // Omset Eorder END

  public function byIndikatorKeberhasilanAset(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $request->merge(['req_kasatpel_id' => $kasatpel_id]);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $request->merge(['req_pendamping_id' => $pendamping_id]);
      }
    }

    $tags = [PesertaIndikator::CACHE_TAG];
    $tahun = $request->tahun;
    if ($tahun == "2018" || $tahun == "all") {
      $tags = [PesertaIndikator::CACHE_TAG, PesertaIndikatorPra::CACHE_TAG];
    }
    $cache_key = PesertaIndikator::CACHE_TAG . $tahun . '-indkebaset-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd) {
      $result = $this->dashboard->getIndikatorKeberhasilanAset($kode_skpd, $request->tahun);
      return $result;
    });
    return response()->json($data);
  }

  public function profil_usaha_wilayah($filter, Request $request)
  {
    //dd('profil_usaha_wilayah');
    cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $tags = [ProfilPeserta::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG];
    $cache_key = PesertaProfilUsaha::CACHE_TAG . $kode_skpd . '-ppuwilayah-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd, $filter) {
      $result = $this->dashboard->getProfilUsahaWilayah($kode_skpd, $filter);
      return $result;
    });

    // $data = $this->dashboard->getProfilUsahaWilayah($kode_skpd);
    return response()->json($data);
  }

  public function profil_jenis_usaha($filter, Request $request)
  {

    cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $tags = [ProfilPeserta::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG];
    $cache_key = PesertaProfilUsaha::CACHE_TAG . $kode_skpd . '-ppujenisusaha-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd, $filter) {
      $result = $this->dashboard->getProfilJenisUsaha($kode_skpd, $filter);
      return $result;
    });
   // dd($data);exit;
    // $data = $this->dashboard->getProfilJenisUsaha($kode_skpd);
    return response()->json($data);
  }

  public function goDigital($filter, Request $request)
  {
    cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $tags = [ProfilPeserta::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG, LinkPemasaraUsaha::CACHE_TAG];
    $cache_key = LinkPemasaraUsaha::CACHE_TAG . $kode_skpd . '-url-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd, $filter) {
      $result = array();
      array_push($result,$this->dashboard->getDataGoDigital($kode_skpd, $filter));
      array_push($result,$this->dashboard->getDataGoDigitalEorder($kode_skpd, $filter));
     // dd($result);
      return $result;
    });

    return response()->json($data);
  }

  // GetDigitalEorder
  public function goDigitalEorder($filter, Request $request)
  {
    cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $tags = [ProfilPeserta::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG, LinkPemasaraUsaha::CACHE_TAG];
    $cache_key = LinkPemasaraUsaha::CACHE_TAG . $kode_skpd . '-urll-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd, $filter) {
      $result = $this->dashboard->getDataGoDigitalEorder($kode_skpd, $filter);
      return $result;
    });

    return response()->json($data);
  }


    public function export_perorangan($filter, Request $request)
  {
    //dd($filter);

    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {

    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->export_perorangan($kode_skpd, $filter);
   // return $data;
    return $this->exportExcel(
      $data,
      'data_perorangan_go_digital_'
    );

    return response()->json($data);
  }
  // Export E-Order START
  public function export_eorder(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
      // if (!auth()->user()->is_super_admin) {
      //   $id = auth()->user()->profil->id;
      // }
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->export_eorder($kode_skpd);
    return $this->exportExcel(
      $data,
      'data_eorder_go_digital_'
    );
  }
  // Export E-Order END

  public function export_perplatform($filter, Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
      // if (!auth()->user()->is_super_admin) {
      //   $id = auth()->user()->profil->id;
      // }
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->export_perplatform($kode_skpd, $filter);
    return $this->exportExcel(
      $data,
      'data_perplatform_go_digital_'
    );
  }

  public function exportPesertaByJenisUsaha($filter, Request $request) {

    //dd($filter);

    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {

    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->exportPesertaByJenisUsaha($kode_skpd, $filter);
   // return $data;
    return $this->exportExcel(
      $data,
      'data_by_jenis_usaha_'
    );

    return response()->json($data);
  }

  public function byIndikatorKeberhasilanTenagaKerja(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $request->merge(['req_kasatpel_id' => $kasatpel_id]);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $request->merge(['req_pendamping_id' => $pendamping_id]);
      }
    }

    $tags = [PesertaIndikator::CACHE_TAG];
    $tahun = $request->tahun;
    if ($tahun == "2018" || $tahun == "all") {
      $tags = [PesertaIndikator::CACHE_TAG, PesertaIndikatorPra::CACHE_TAG];
    }
    $cache_key = PesertaIndikator::CACHE_TAG . $tahun . '-indkebtenagakerja-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd) {
      $result = $this->dashboard->getIndikatorKeberhasilanTenagaKerja($kode_skpd, $request->tahun);
      return $result;
    });

    return response()->json($data);
  }

  public function byIndikatorKeberhasilanPersentase(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $request->merge(['req_kasatpel_id' => $kasatpel_id]);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $request->merge(['req_pendamping_id' => $pendamping_id]);
      }
    }

    $tags = [PesertaIndikator::CACHE_TAG, PesertaTahapan::CACHE_TAG, ProfilPeserta::CACHE_TAG];
    $tahun = $request->tahun;
    if ($tahun == "2018" || $tahun == "all") {
      $tags = [PesertaIndikator::CACHE_TAG, PesertaIndikatorPra::CACHE_TAG, PesertaTahapan::CACHE_TAG, ProfilPeserta::CACHE_TAG];
    }
    $cache_key = PesertaIndikator::CACHE_TAG . $tahun . '-indkebpersen-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd) {
      $result = $this->dashboard->getIndikatorKeberhasilanPersentase($kode_skpd, $request->tahun);
      return $result;
    });
    return response()->json($data);
  }

  public function pivotIndikatorKeberhasilanSkpd(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    $user_id = optional(auth()->user()->profil)->id;

    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $skpd_kode = '';
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_kode = $kode_skpd;
    }

    $tags = [PesertaIndikator::CACHE_TAG, PesertaPraPkt::CACHE_TAG, PesertaTahapan::CACHE_TAG,  Skpd::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG];
    if ($tahun == "2018" || $tahun == "all") {
      $tags = [PesertaIndikator::CACHE_TAG, PesertaIndikatorPra::CACHE_TAG, PesertaPraPkt::CACHE_TAG, PesertaTahapan::CACHE_TAG,  Skpd::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG];
    }
    $cache_key = PesertaIndikator::CACHE_TAG . '-indkebskpd-' . '-'.md5($user_id).'-' . $tahun . $skpd_kode;
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $result = $this->dashboard->pivotIndikatorSkpd($kode_skpd, $tahun);
      return $result;
    });
    return response()->json($data);
  }

  public function pivotIndikatorKeberhasilanUkpd($skpd, $tahun)
  {
    $cache_key = PesertaIndikator::CACHE_TAG . '-indkebukpd-' . $tahun . $skpd;
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [PesertaIndikator::CACHE_TAG, PesertaPraPkt::CACHE_TAG, PesertaTahapan::CACHE_TAG,  Skpd::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($tahun, $skpd) {
      return $this->dashboard->pivotIndikatorUkpd($skpd, $tahun);
    });
    return response()->json($data);
  }

  public function byIndikatorKeberhasilanAll(Request $request)
  {
    $data = $this->dashboard->getIndikatorKeberhasilanAll($request->tahun);
    return response()->json($data);
  }

  public function rekrutmenTahapan(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $request->merge(['req_skpd_kode' => $kode_skpd]);
    $tahun = $request->tahun;
    // $cache_key = RekrutmenPendaftar::CACHE_TAG . '-rektahapan-' . $tahun .md5(json_encode($request->all()));
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([RekrutmenPendaftar::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $kode_skpd) {
      $result = $this->dashboard->rekrutmenTahapan($kode_skpd, $request->tahun);
      return $result;
    // });
    // $data = $this->dashboard->rekrutmenTahapan($kode_skpd, $request->tahun);
    return response()->json($data);
  }

  public function rekrutmenSkpd(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $tahun = $request->tahun;
    $request->merge(['req_skpd_kode' => $kode_skpd]);
    // $cache_key = RekrutmenPendaftar::CACHE_TAG . '-rekskpd-' .$tahun. md5(json_encode($request->all()));
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([RekrutmenPendaftar::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $kode_skpd) {
      $result = $this->dashboard->rekrutmenSkpd($kode_skpd, $request->tahun);
      return $result;
    // });
    // $data = $this->dashboard->rekrutmenSkpd($kode_skpd, $request->tahun);
    return response()->json($data);
  }

  public function pivotRekrutmenSkpd($tahun, Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    // $cache_key = RekrutmenPendaftar::CACHE_TAG . '-pivotrekskpd-' . $tahun . $kode_skpd;
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([RekrutmenPendaftar::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $result = $this->dashboard->pivotRekrutmenSkpd($kode_skpd, $tahun);
      return $result;
    // });
    // $data = $this->dashboard->pivotRekrutmenSkpd($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function pivotRekrutmenUkpd($skpd, $tahun)
  {
    $cache_key = RekrutmenPendaftar::CACHE_TAG . '-pivotrekukpd-' . $tahun . $skpd;
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([RekrutmenPendaftar::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($tahun, $skpd) {
      $result = $this->dashboard->pivotRekrutmenUkpd($skpd, $tahun);
      return $result;
    });
    // $data = $this->dashboard->pivotRekrutmenUkpd($skpd, $tahun);

    return response()->json($data);
  }

  // statistik omset, aset, tenaga kerja @dashboard peserta  =========================
  // omset
  public function statistikOmset(Request $request)
  {
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
    } catch (\Throwable $th) {
      //throw $th;
    }

    $data = $this->dashboard->getStatistikOmset($tahun, $id);
    return response()->json($data);
  }

  public function statistikQris(Request $request)
  {
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
    } catch (\Throwable $th) {
      //throw $th;
    }

    $data = $this->dashboard->getStatistikQris($tahun, $id);
    return response()->json($data);
  }


  public function statisticEorder(Request $request)
  {
    $tahun = $request->tahun;
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');



    $data = $this->dashboard->getStatisticEorder($tahun, $kode_skpd);
    return response()->json($data);

  }

  // omset Eorder
  public function statistikOmsetEorder(Request $request)
  {
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
    } catch (\Throwable $th) {
      //throw $th;
    }

    $data = $this->dashboard->getStatistikOmsetEorder($tahun, $id);
    return response()->json($data);
  }

  // aset
  public function statistikAset(Request $request)
  {
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
    } catch (\Throwable $th) {
      //throw $th;
    }

    $data = $this->dashboard->getStatistikAset($tahun, $id);
    return response()->json($data);
  }

  // tenaga kerja
  public function statistikTenagaKerja(Request $request)
  {
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
    } catch (\Throwable $th) {
      //throw $th;
    }

    $data = $this->dashboard->getStatistikTenagaKerja($tahun, $id);
    return response()->json($data);
  }

  public function exportExcel($columns, $fileName)
  {
    $currentDate = date('dmY-His');

    return (new FastExcel($columns))->download("$fileName-export-$currentDate.xlsx");
  }

  public function exportDataSkpdPembinaEorder(Request $request)
  {
    $data = $this->dashboard->exportDataSkpdPembinaEorder();
    return $this->exportExcel(
      $data,
      'skpd_pembina_eorder' . '_'
    );
  }

  public function pesertaInputProfilUsaha($filter, Request $request)
  {
    //dd($filter);
   // cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $result = $this->dashboard->pesertaInputProfilUsaha($kode_skpd, $filter);

    return response()->json($result);
  }

  public function pesertaBelumPunyaUsaha($filter, Request $request)
  {
    //dd($filter);
    cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';


    $result = $this->dashboard->pesertaBelumPunyaUsaha($kode_skpd, $filter);

    return response()->json($result);
  }


  public function pesertaBelumInputProfilUsaha($filter, Request $request)
  {
    //dd($filter);
    cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $result = $this->dashboard->pesertaBelumInputProfilUsaha($kode_skpd, $filter);

    return response()->json($result);
  }

  public function daftarPesertaProfilUsaha(Request $request)
  {

    cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {

    }
    $filter = '';
    $kode_skpd = $skpd ? $skpd->kode : '';
    /*
    $result = $this->dashboard->daftarPesertaProfilUsaha($kode_skpd, $filter);

    return response()->json($result);

    $profil = auth()->user()->profil;
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }
*/
    $query = \DB::table('profil_peserta')->select(
      'PROFIL_PESERTA.NIK',
      'PROFIL_PESERTA.NAMA',
      'PROFIL_PESERTA.EMAIL',
      'PROFIL_PESERTA.PONSEL',
      'REF_SKPD.NAMA as NAMA_SKPD',
      'PROFIL_PENDAMPING.NAMA as NAMA_PENDAMPING',
    )
    ->leftJoin('v_profil_usaha','v_profil_usaha.nik','=','profil_peserta.nik')
    ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
    ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.PESERTA_ID','=','PROFIL_PESERTA.ID')
    ->leftJoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','=','PESERTA_KELOMPOK_SASARAN.PENDAMPING_ID')
    ->leftJoin('PROFIL_KASATPEL','PROFIL_KASATPEL.ID','=','PROFIL_PENDAMPING.KASATPEL_ID')
    ->join('REF_KELOMPOK_SASARAN','REF_KELOMPOK_SASARAN.ID','=','PESERTA_KELOMPOK_SASARAN.KELOMPOK_SASARAN_ID')
    ->join('REF_SKPD','REF_SKPD.ID','=','PROFIL_PESERTA.SKPD_ID')
    ->where('PROFIL_PESERTA.ACTIVE', 1)
    ->where('V_PROFIL_USAHA.OPERASIONAL_USAHA', 1)
    ->where('REF_KELOMPOK_SASARAN.ACTIVE', 1)
    ->whereRaw('v_profil_usaha.nik is not null');

    $query = $query->groupBy('PROFIL_PESERTA.NIK','PROFIL_PESERTA.NAMA','PROFIL_PESERTA.EMAIL','PROFIL_PESERTA.PONSEL','REF_SKPD.NAMA','PROFIL_PENDAMPING.NAMA');
/*
    if($filter_select == 'reaktivasi'){
      $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    }
*/
    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }
  //  dd(getQueries($query));
    $mapping = $query->get()->map(function ($row) {
      return [
        'NIK' => $row->nik,
        'Nama Lengkap' => $row->nama,
        'Email' => $row->email,
        'Ponsel' => $row->ponsel,
        'SKPD' => $row->nama_skpd,
        'Nama Pendamping' => $row->nama_pendamping,
      ];

    });


    $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
      'profil_peserta.nik',
      'profil_peserta.nama',
    ]);

    $data = $requestSearchQuery->result([
      'profil_peserta.nik',
      'profil_peserta.nama',
    ]);
   // dd($data);exit;
    return $data;


  }


}
