<?php

namespace App\Http\Controllers\Backend;

use Hashids\Hashids;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Repositories\DashboardJakpreneurRepository;
use App\Repositories\DashboardJakpreneurExportRepository;
use App\Repositories\DashboardJakpreneurDetailsRepository;
use App\Models\ProfilPeserta;
use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle;
use App\Http\Resources\RekomendasiPesertaResource;

class DashboardJakpreneurController extends BackendController
{
  /**
  * @var DashboardJakpreneurRepository
  */
  protected $dashboard, $dashboardDetails, $dashboardExport;
  
  /**
  * Create a new controller instance.
  *
  * @param \App\Repositories\DashboardJakpreneurRepository $dashboard
  */
  public function __construct(DashboardJakpreneurRepository $dashboard, DashboardJakpreneurDetailsRepository $dashboardDetails, DashboardJakpreneurExportRepository $dashboardExport)
  {
    $this->dashboard = $dashboard;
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
    
    $data = $this->dashboard->statistikPeserta($kode_skpd);
    return response()->json($data);
  }
  
  // klasifikasi
  public function klasifikasiPeserta(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->klasifikasiPeserta($kode_skpd);
    return response()->json($data);
  }
  
  // realisasi
  public function realisasiPeserta(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->realisasiPeserta($kode_skpd);
    return response()->json($data);
  }
  
  //pendidikan
  public function pendidikanPeserta(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->pendidikanPeserta($kode_skpd);
    return response()->json($data);
  }
  
  //gender
  public function genderPeserta(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->genderPeserta($kode_skpd);
    return response()->json($data);
  }
  
  public function exportGenderPeserta(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->exportGenderPeserta($kode_skpd);
    return $this->exportExcel(
      $data,
      'jenis_kelamin_peserta'
    );
  }
  
  //skpd
  public function skpdPeserta(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->genderPeserta($kode_skpd);
    return response()->json($data);
    
  }
  
  //wilayah
  public function wilayahPeserta(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->genderPeserta($kode_skpd);
    return response()->json($data);
  }
  
  
  /**
  * Detail Dashboard
  */
  public function detailRealisasi(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->detailRealisasi($kode_skpd);
    return response()->json($data);
  }
  
  public function havePendamping(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->havePendamping($kode_skpd);
    return response()->json($data);
  }
  
  public function detailRealisasiTiapBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->detailRealisasiTiapBulan($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pesertaAPBD(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pesertaAPBD($kode_skpd);
    return response()->json($data);
  }
  
  public function pesertaKolaborasi(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pesertaKolaborasi($kode_skpd);
    return response()->json($data);
  }
  
  public function pesertaWuib(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pesertaPelatihanWuib($kode_skpd);
    return response()->json($data);
  }
  
  public function pelatihanHasNoDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pelatihanHasNoDetails($kode_skpd);
    return response()->json($data);
  }
  
  public function pelatihanDilaksanakan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pelatihanDilaksanakan($kode_skpd);
    return response()->json($data);
  }
  
  public function pelatihanTiapBulanHasNoDetails(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pelatihanTiapBulanHasNoDetails($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pelatihanTiapBulanAPBD(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pelatihanTiapBulanAPBD($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pesertaPelatihanTiapBulanAPBD(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pesertaPelatihanTiapBulanAPBD($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pelatihanTiapBulanKolaborasi(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pelatihanTiapBulanKolaborasi($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pesertaPelatihanTiapBulanKolaborasi(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pesertaPelatihanTiapBulanKolaborasi($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pelatihanTiapBulanWUIB(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pelatihanTiapBulanWUIB($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pesertaPelatihanTiapBulanWUIB(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pesertaPelatihanTiapBulanWUIB($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pendampinganDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pendampinganDetails($kode_skpd);
    return response()->json($data);
  }
  
  public function pendampinganTiapBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pendampinganTiapBulan($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pesertaPendampinganHasNoDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pesertaPendampinganHasNoDetails($kode_skpd);
    return response()->json($data);
    
  }
  
  public function pesertaPendampinganTiapBulanHasNoDetails(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    // $skpd = $request->skpd;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    // $kode_skpd = $skpd ? $skpd->kode : '';
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pesertaPendampinganTiapBulanHasNoDetails($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function perijinanDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->perijinanDetails($kode_skpd);
    return response()->json($data);
  }
  
  public function perijinanTiapBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->perijinanTiapBulan($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pesertaPerizinanHasNoDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pesertaPerizinanHasNoDetails($kode_skpd);
    return response()->json($data);
  }
  
  public function pesertaPerizinanTiapBulanHasNoDetails(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pesertaPerizinanTiapBulanHasNoDetails($kode_skpd, $tahun);
    return response()->json($data);
    
    
  }
  
  public function getJenisPerijinan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->getJenisPerijinan($kode_skpd);
    return response()->json($data);
    
  }
  
  public function jenisPerijinan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->jenisPerijinan($kode_skpd);
    return response()->json($data);
  }
  
  public function pemasaranHasNoDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pemasaranHasNoDetails($kode_skpd);
    
    return response()->json($data);
    
  }
  
  public function pemasaranDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pemasaranDetails($kode_skpd);
    return response()->json($data);
  }
  
  public function eventPemasaran(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->eventPemasaran($kode_skpd);
    return response()->json($data);
  }
  
  public function pemasaranTiapBulanHasNoDetails(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pemasaranTiapBulanHasNoDetails($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pemasaranTiapBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pemasaranTiapBulan($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pemasaranEorderTiapTahun(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pemasaranEorderTiapTahun($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pelaporanKeuanganHasNoDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pelaporanKeuanganHasNoDetails($kode_skpd);
    return response()->json($data);
  }
  
  public function pelaporanKeuanganTiapBulanHasNoDetails(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pelaporanKeuanganTiapBulanHasNoDetails($kode_skpd, $tahun);
    
    return response()->json($data);
  }
  
  
  public function pelaporanKeuanganDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pelaporanKeuanganDetails($kode_skpd);
    return response()->json($data);
  }
  
  public function pelaporanKeuanganTiapBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pelaporanKeuanganTiapBulan($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pemodalanDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pemodalanDetails($kode_skpd);
    return response()->json($data);
  }
  
  public function pesertaHasNotDetails(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardDetails->pesertaHasNotDetails($kode_skpd);
    return response()->json($data);
  }
  
  public function pesertaTidakAdaDetail(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    
    $data = $this->dashboardDetails->pesertaTidakAdaDetail($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function pemodalanTiapBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboardDetails->pemodalanTiapBulan($kode_skpd, $tahun);
    return response()->json($data);
  }
  
  public function seriesAddressPeserta($jenis = 'prop', Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $filter = $request->get('filter');
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->seriesAddressPeserta($kode_skpd, $jenis, $filter);
    return response()->json($data);
  }
  
  public function klasifikasiUmur(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->klasifikasiUmur($kode_skpd);
    return response()->json($data);
  }
  
  public function seriesSkpdPeserta(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $urutan = $request->get('urutan');
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    
    $data = $this->dashboard->seriesSkpdPeserta($kode_skpd, $urutan);
    return response()->json($data);
  }
  
  public function seriesUkpdPeserta(Request $request) {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $urutan = $request->get('urutan');
    $kode_skpd = $skpd ? $skpd->kode : $request->skpd;
    
    $data = $this->dashboard->seriesUkpdPeserta($kode_skpd, $urutan);
    return response()->json($data);
  }
  
  /*
  Export dashboard v2
  */
  public function exportPesertaStatistik(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaStatistik($kode_skpd);
    
    return $this->exportExcel(
      $data,
      'statistik_peserta_aktif_nonaktif'
    );
  }
  
  public function exportPesertaPraPktStatistik(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPraPktStatistik($kode_skpd);
    
    return $this->exportExcel(
      $data,
      'statistik_peserta_prapkt_aktif'
    );
  }
  
  public function exportPesertaSelisihStatistik(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaSelisihStatistik($kode_skpd);
    
    return $this->exportExcel(
      $data,
      'statistik_peserta_selisih'
    );
  }
  
  public function exportPesertaKlasifikasi(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaKlasifikasi($kode_skpd);
    
    return $this->exportExcel(
      $data,
      'peserta_klasifikasi'
    );
  }
  
  public function exportPesertaPendaftaran(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPendaftaran($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pendaftaran'.$request->params
    );
  }
  
  // Export Capaian Realisasi START
  // PENDAFTARAN START
  public function exportCaprealPesertaPendaftaran(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportCaprealPesertaPendaftaran($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_capaian_realisasi_peserta_pendaftaran'.$request->params
    );
  }
  // PENDAFTARAN END
  
  // PELATIHAN START
  public function exportCaprealPesertaPelatihan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportCaprealPesertaPelatihan($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_capaian_realisasi_peserta_pelatihan'.$request->params
    );
  }
  // PELATIHAN END
  
  // PENDAMPINGAN START
  public function exportCaprealPesertaPendampingan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    $data = $this->dashboardExport->exportCaprealPesertaPendampingan($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_capaian_realisasi_peserta_pendampingan'.$request->params
    );
  }
  // PENDAMPINGAN END
  // PERIJINAN START
  public function exportCaprealPesertaPerijinan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportCaprealPesertaPerijianan($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_capaian_realisasi_peserta_perijinan'.$request->params
    );
  }
  // PERIJINAN END
  // PEMASARAN START
  public function exportCaprealPesertaPemasaran(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportCaprealPesertaPemasaran($request, $kode_skpd);
    // dd($data);
    //return $data;
    
    return $this->exportExcel(
      $data,
      'dashboard_capaian_realisasi_peserta_pemasaran'.$request->params
    );
    
  }
  // PEMASARAN END
  // PelaporanKeuangan START
  public function exportCaprealPesertaPelaporanKeuangan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportCaprealPesertaPelaporanKeuangan($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_capaian_realisasi_peserta_pelaporan_keuangan'.$request->params
    );
  }
  // PelaporanKeuangan END
  
  // PEMODALAN START
  public function exportCaprealPesertaPemodalan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportCaprealPesertaPemodalan($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_capaian_realisasi_peserta_pemodalan'.$request->params
    );
  }
  // PEMODALAN END
  
  
  
  // Export Capaian Realisasi END
  
  public function exportPesertaBelumSet(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaBelumSet($request, $kode_skpd);
    
    return $this->exportExcel(
      $data,
      'dashboard_peserta_belum_memiliki_pendamping-'.$request->params
    );
  }
  
  public function exportPesertaPelatihanAPBD(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPelatihanAPBD($request, $kode_skpd);
    // dd($data);
    
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pelatihan_apbd'.$request->params
    );
    
  }
  
  public function exportPesertaPelatihanKolaborasi(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPelatihanKolaborasi($request, $kode_skpd);
    
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pelatihan_kolaborasi_'.$request->params
    );
  }
  
  public function exportPesertaPelatihanWuib(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPelatihanWuib($request, $kode_skpd);
    
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pelatihan_wuib_'.$request->params
    );
  }
  
  public function exportPesertaPelatihanDilaksanakan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPelatihanDilaksanakan($request, $kode_skpd);
    
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pelatihan_dilaksanakan_'.$request->params
    );
  }
  
  public function exportPesertaPendampingan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPendampingan($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pendampingan_'.$request->params
    );
  }
  
  public function exportPesertaPerijinan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPerijinan($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_peserta_perijinan_'.$request->params
    );
  }
  
  public function exportByJenisPerizinan(Request $request)
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $perizinan = collect(explode(',', $params['perizinan']));
    
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    if ($perizinan[0] == 2) {
      $data = $this->dashboardExport->exportByJenisPerijinanPirt($request, $kode_skpd);
    } elseif ($perizinan[0] == 33) {
      $data = $this->dashboardExport->exportBySertifikatHalal($request, $kode_skpd);
      // return '33';
      
    } else {
      
      $data = $this->dashboardExport->exportByJenisPerijinan($request, $kode_skpd);
    }
    // $data = $this->dashboardExport->exportByJenisPerijinan($request, $kode_skpd);
    
    return $this->exportExcel(
      $data,
      'dashboard_peserta_perijinan_by_jenis_' . $request->params
    );
    
  }
  
  public function ExportPesertaPerizinanHasNoDetails()
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->ExportPesertaPerizinanHasNoDetails($kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_peserta_perizinan_tidak_punya_detail'
    );
    
  }
  
  public function ExportPesertaPendampinganHasNoDetails()
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->ExportPesertaPendampinganHasNoDetails($kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pendampingan_tidak_punya_detail'
    );
  }
  
  public function exportPesertaPelatihanHasNoDetail()
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPelatihanHasNoDetail($kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pelatihan_tidak_punya_detail'
    );
  }
  
  public function exportPemasaranHasNoDetails()
  {
    
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPemasaranHasNoDetails($kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard1_peserta_pemasaran_tidak_punya_detail'
    );
  }
  
  public function exportPesertaPemasaran(Request $request)
  {
    
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPemasaran($request, $kode_skpd);
    //return $data;
    
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pemasaran_'.$request->params
    );
    
  }
  
  public function exportEventDilaksanakan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportEventDilaksanakan($request, $kode_skpd);
    
    
    return $this->exportExcel(
      $data,
      'dashboard_peserta_event_dilaksanakan_'.$request->params
    );
    
  }
  
  public function exportPelaporanKeuanganHasNoDetail(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPelaporanKeuanganHasNoDetail($kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pelaporan_keuangan_tidak_punya_detail'
    );
  }
  
  public function exportPesertaPelaporanKeuangan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPelaporanKeuangan($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pelaporan_keuangan_'.$request->params
    );
  }
  
  public function exportPesertaTidakPunyaDetail(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaTidakPunyaDetail($kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard2_peserta_tidak_punya_detail'
    );
  }
  
  public function exportPesertaPemodalan(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboardExport->exportPesertaPemodalan($request, $kode_skpd);
    return $this->exportExcel(
      $data,
      'dashboard_peserta_pemodalan_'.$request->params
    );
  }
  
  public function exportExcel($columns, $fileName)
  {
    $currentDate = date('dmY-His');
    
    return (new FastExcel($columns))->download("$fileName-export-$currentDate.xlsx");
  }
  
  public function statistikKatalog(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->statistikKatalog($kode_skpd, $request);
    return response()->json($data);
  }
  
  /**
  * for dashboard rekomendasi peserta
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
    
    $data = $this->dashboard->statistikRekomendasiPeserta($request);
    return response()->json($data);
  }
  
  /**
  * for dashboard reaktivasi
  * @param Request
  * @return response()
  */
  public function statistikReaktivasi(Request $request) {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $data = $this->dashboard->statistikReaktivasi($kode_skpd, $request);
    //var_dump($data);
    return response()->json($data);
  }
  
  /**
  * list data dashborad
  */
  public function listReaktivasi(Request $request) {
    $profil = auth()->user()->profil;
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }
    
    
    $report_name = 'Report Data Reaktivasi';
    if($request->exportData == 'true'){
      
      $hashids = new Hashids(base64_encode(config('app.name')), 5);
      $decode = $hashids->decodeHex($request->params);
      $params = collect(json_decode(pack("H*", $decode)));
      
      $query = \DB::table('profil_peserta')
      ->select([
        'users.id as user_id',
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.email',
        'users_reaktivasi.nomor_whatsapp',
        'profil_peserta.kecamatan',
        'profil_peserta.alamat',
        'users_profil_usaha.id as id_profil_usaha',
        'users_profil_usaha.jenis_usaha',
        'users_profil_usaha.nama_lengkap_perusahaan',
        'users_profil_usaha.nama_komersil',
        'users_profil_usaha.modal_usaha',
        'users_profil_usaha.mulai_beroperasi',
        'users_profil_usaha.verifikasi',
        'users_profil_usaha.created_at',
        'users_profil_usaha.updated_at',
        'users_profil_usaha.kecamatan as kecamatan_usaha',
        'users_reaktivasi.created_at as tanggal_reaktivasi',
        'users.profil_id',
        'ref_skpd.nama as nama_skpd',
        'profil_pendamping.nama as nama_pendamping',
        \DB::raw('EXTRACT (YEAR from PROFIL_PESERTA.CREATED_AT) as tahun_join'),
        \DB::raw("(SELECT listagg(rownum||'. '||NAMA_PELATIHAN, '; '||CHR(13) )
        FROM REKOMENDASI_PELATIHAN
        WHERE REKOMENDASI_PELATIHAN.USER_ID = USERS.ID
        GROUP BY REKOMENDASI_PELATIHAN.USER_ID) as nama_pelatihan"),
        \DB::raw('(select count(id) from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS_PROFIL_USAHA"."USER_ID" ) as JUMLAH_PELATIHAN'),
        ])
        ->where('profil_peserta.active', '1')
        ->where('users.profil_type', 'App\Models\ProfilPeserta')
        ->where('ref_kelompok_sasaran.active', 1)
        ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
        ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftjoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id');
        
        $query = $query->where('users_reaktivasi.aktivasi_whatsapp',1);
        
        
        if (!empty($kode_skpd)) {
          $skpd_ids = $this->mappingSkpd($kode_skpd);
          if (!auth()->user()->isAdminUmkm()) {
            $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
          }
        }
        
        if (auth()->user()->isKasatpel()) {
          $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
        }
        
        if($request['status'] != ''){
          if($request['status'] == 'satu'){
            $query = $query->whereNotNull('users_profil_usaha.id');
            $report_name = $report_name.' - Sudah Punya Usaha';
          }
          
          if($request['status'] == 'dua'){
            $query = $query->whereNotNull('users_profil_usaha.id')
            ->where('users_profil_usaha.verifikasi',1);
            $report_name = $report_name.' - Sudah Punya Usaha & Sudah Verifikasi';
          }
          
          if($request['status'] == 'tiga'){
            $query = $query->whereNotNull('users_profil_usaha.id')
            ->whereNull('users_profil_usaha.verifikasi');
            $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
          }
          
          if($request['status'] == 'empat'){
            $query = $query->whereNull('users_profil_usaha.id');
            $report_name = $report_name.' - Belum Punya Usaha';
          }
          
          if($request['status'] == 'lima'){
            $query = $query->whereRaw('EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS"."ID" )');
            $report_name = $report_name.' - Sudah ada Rekomendasi';
          }
          if($request['status'] == 'enam'){
            
            $query = $query->where(function ($query) {
              $query->whereNull('users_profil_usaha.id')
              ->orWhere(function($query) {
                $query->whereNotNull('users_profil_usaha.id')
                ->where('users_profil_usaha.verifikasi',1);
              });
            });
            
            $query = $query->whereRaw('NOT EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS"."ID" )');
            $report_name = $report_name.' - Belum ada Rekomendasi';
            
          }
        }
        $query = $query->orderBy('profil_peserta.nik');
        
        $mapping = $query->get()->map(function ($row) {
          $rekomendasi = "";
          $index = 1;
          if($row->nama_pelatihan != ''){
            $status_rekomendasi = "SUDAH REKOMENDASI";
          }else{
            $status_rekomendasi = "BELUM REKOMENDASI";
          }
          
          /*
          if(!empty($row->user->rekomendasiPeserta)){
            foreach($row->user->rekomendasiPeserta as $rekomendasiPeserta) {
              $rekomendasi .= "{$index}. {$rekomendasiPeserta->nama_pelatihan} ";
              $index++;
            }
            $status_rekomendasi = "SUDAH";
          }else{
            $status_rekomendasi = "BELUM";
          }
          */
          
          return [
            'NIK' => $row->nik,
            'Nama Peserta' => $row->nama,
            'Telepon Peserta' => $row->nomor_whatsapp,
            'Punya usaha' => $row->id_profil_usaha ? 'SUDAH PUNYA USAHA' : "BELUM PUNYA USAHA",
            'Terverifikasi' => $row->verifikasi ? 'SUDAH TERVERIFIKASI' : "BELUM TERVERIFIKASI",
            'Jenis Usaha' => $row->jenis_usaha,
            'Nama Komersil' => $row->nama_komersil,
            'Kecamatan Usaha' => $row->kecamatan_usaha,
            'Rekomendasi' => $status_rekomendasi,
            'Hasil Rekomendasi' => $row->nama_pelatihan,
            'Alamat Peserta' => $row->alamat,
            'Kecamatan' => $row->kecamatan,
            'Nama SKPD' => $row->nama_skpd,
            'Nama Pendamping' => $row->nama_pendamping,
            'Tahun Bergabung' => $row->tahun_join,
            'Tanggal Reaktivasi' => $row->tanggal_reaktivasi,
          ];
          
        });
        
        return $this->exportExcel(
          $mapping,$report_name
        );
        
        
      }else{
        $query = ProfilPeserta::with('user.rekomendasiPeserta')
        ->select([
          'users.id as user_id',
          'profil_peserta.nik',
          'profil_peserta.nama',
          'profil_peserta.email',
          'users_reaktivasi.nomor_whatsapp',
          'profil_peserta.kecamatan',
          'users_profil_usaha.id as id_profil_usaha',
          'users_profil_usaha.jenis_usaha',
          'users_profil_usaha.nama_lengkap_perusahaan',
          'users_profil_usaha.nama_komersil',
          'users_profil_usaha.modal_usaha',
          'users_profil_usaha.mulai_beroperasi',
          'users_profil_usaha.verifikasi',
          'users_profil_usaha.created_at',
          'users_profil_usaha.updated_at',
          'users.profil_id',
          \DB::raw('EXTRACT (YEAR from PROFIL_PESERTA.CREATED_AT) as tahun_join'),
          \DB::raw("(SELECT listagg(rownum||'. '||NAMA_PELATIHAN, '; '||CHR(13) )
          FROM REKOMENDASI_PELATIHAN
          WHERE REKOMENDASI_PELATIHAN.USER_ID = USERS.ID
          GROUP BY REKOMENDASI_PELATIHAN.USER_ID) as nama_pelatihan"),
          \DB::raw('(select count(id) from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS"."ID" ) as JUMLAH_PELATIHAN'),
          ])
          ->where('profil_peserta.active', '1')
          ->where('users.profil_type', 'App\Models\ProfilPeserta')
          ->where('ref_kelompok_sasaran.active', 1)
          // ->where('users_reaktivasi.form_reaktivasi', 0)
          ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
          ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
          ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
          ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
          ->leftjoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
          ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
          ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id');
          
          $query = $query->where('users_reaktivasi.aktivasi_whatsapp',1);
          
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
            
            if($request->status == 'satu'){
              $query = $query->whereNotNull('users_profil_usaha.id');
              $report_name = $report_name.' - Sudah Punya Usaha';
            }
            
            if($request->status == 'dua'){
              $query = $query->whereNotNull('users_profil_usaha.id')
              ->where('users_profil_usaha.verifikasi',1);
              $report_name = $report_name.' - Sudah Punya Usaha & Sudah Verifikasi';
            }
            
            if($request->status == 'tiga'){
              $query = $query->whereNotNull('users_profil_usaha.id')
              ->whereNull('users_profil_usaha.verifikasi');
              $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
            }
            
            if($request->status == 'empat'){
              $query = $query->whereNull('users_profil_usaha.id');
              $report_name = $report_name.' - Belum Punya Usaha';
            }
            
            if($request->status == 'lima'){
              $query = $query->whereRaw('EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS"."ID" )');
              $report_name = $report_name.' - Sudah ada Rekomendasi';
            }
            if($request->status == 'enam'){
              $query = $query->where(function ($query) {
                $query->whereNull('users_profil_usaha.id')
                ->orWhere(function($query) {
                  $query->whereNotNull('users_profil_usaha.id')
                  ->where('users_profil_usaha.verifikasi',1);
                });
              });
              
              $query = $query->whereRaw('NOT EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS"."ID" )');
              
            }
            
          }
          //  $query = $query->where('profil_peserta.nik',3174106808760011);
          $query = $query->orderBy('profil_peserta.nik');
          
          // return getqueries($query);
          // die();
          $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
            'jenis_usaha',
            'nama_lengkap_perusahaan',
            'modal_usaha',
            'mulai_beroperasi',
            'profil_peserta.nik',
            'profil_peserta.nama',
          ]);
          
          
          $data = $requestSearchQuery->result([
            'jenis_usaha',
            'nama_lengkap_perusahaan',
            'modal_usaha',
            'mulai_beroperasi',
            'profil_peserta.nik',
            'profil_peserta.nama',
          ]);
          
          
          return RekomendasiPesertaResource::collection($data);
          
        }
        
        
      }
      
      public function listReaktivasi2(Request $request) {
        
        $profil = auth()->user()->profil;
        $skpd = optional(auth()->user()->profil)->skpd;
        if ($skpd) {
          $kode_skpd = $skpd->kode;
        }
        $report_name = 'Report Data Reaktivasi';
        
        $query = \DB::connection(config('database.replica'))
        ->table('USERS_REAKTIVASI')
        ->select([
          'users.id as user_id',
          'profil_peserta.nik',
          'profil_peserta.nama',
          'profil_peserta.email',
          'users_reaktivasi.nomor_whatsapp',
          'profil_peserta.kecamatan',
          'profil_peserta.alamat',
          'ref_skpd.nama as nama_skpd',
          'users_profil_usaha.id as id_profil_usaha',
          'users_profil_usaha.jenis_usaha',
          'users_profil_usaha.nama_lengkap_perusahaan',
          'users_profil_usaha.nama_komersil',
          'users_profil_usaha.modal_usaha',
          'users_profil_usaha.mulai_beroperasi',
          'users_profil_usaha.verifikasi',
          'users_profil_usaha.created_at',
          'users_profil_usaha.updated_at',
          'profil_pendamping.nama as nama_pendamping',
          'users.profil_id',
          'profil_peserta.id',
          \DB::raw("(SELECT listagg(rownum||'. '||NAMA_PELATIHAN, '; '||CHR(13) )
          FROM REKOMENDASI_PELATIHAN
          WHERE REKOMENDASI_PELATIHAN.USER_ID = USERS_PROFIL_USAHA.USER_ID
          GROUP BY REKOMENDASI_PELATIHAN.USER_ID) as nama_pelatihan"),
          ])
          ->where('PROFIL_PESERTA.ACTIVE', '1')
          ->where('USERS.PROFIL_TYPE', 'App\Models\ProfilPeserta')
          ->where('REF_KELOMPOK_SASARAN.ACTIVE', 1)
          ->leftJoin('USERS', 'USERS.ID', '=', 'USERS_REAKTIVASI.USER_ID')
          ->leftJoin('PROFIL_PESERTA', 'PROFIL_PESERTA.ID', '=', 'USERS.PROFIL_ID')
          ->leftJoin('PESERTA_KELOMPOK_SASARAN', 'PESERTA_KELOMPOK_SASARAN.PESERTA_ID', '=', 'PROFIL_PESERTA.ID')
          ->leftJoin('REF_KELOMPOK_SASARAN', 'REF_KELOMPOK_SASARAN.ID', '=', 'PESERTA_KELOMPOK_SASARAN.KELOMPOK_SASARAN_ID')
          ->leftJoin('REF_SKPD', 'REF_SKPD.ID', '=', 'PROFIL_PESERTA.SKPD_ID')
          ->leftJoin('PROFIL_PENDAMPING', 'PROFIL_PENDAMPING.id', '=', 'PESERTA_KELOMPOK_SASARAN.PENDAMPING_ID')
          ->leftJoin('USERS_PROFIL_USAHA', 'USERS_PROFIL_USAHA.USER_ID', '=', 'USERS.ID');
          
          
          if (!empty($kode_skpd)) {
            $skpd_ids = $this->mappingSkpd($kode_skpd);
            if (!auth()->user()->isAdminUmkm()) {
              $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
            }
          }
          
          if($request->has('status')){
            
            if($request->status == 'satu'){
              $query = $query->whereNotNull('users_profil_usaha.id');
              $report_name = $report_name.' - Sudah Punya Usaha';
            }
            
            if($request->status == 'dua'){
              $query = $query->whereNotNull('users_profil_usaha.id')
              ->whereNotNull('users_profil_usaha.verifikasi');
              $report_name = $report_name.' - Sudah Punya Usaha & Sudah Verifikasi';
            }
            
            if($request->status == 'tiga'){
              $query = $query->whereNotNull('users_profil_usaha.id')
              ->whereNull('users_profil_usaha.verifikasi');
              $report_name = $report_name.' - Sudah Punya Usaha & Belum Verifikasi';
            }
            
            if($request->status == 'empat'){
              $query = $query->whereNull('users_profil_usaha.id');
              $report_name = $report_name.' - Belum Punya Usaha';
            }
            
            if($request->status == 'lima'){
              // $query = $query->whereNotNull('rekomendasi_pelatihan.id');
              $query = $query->whereRaw('EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS_PROFIL_USAHA"."USER_ID")');
              $report_name = $report_name.' - Sudah ada Rekomendasi';
            }
            if($request->status == 'enam'){
              //$query = $query->whereNull('rekomendasi_pelatihan.id');
              $query = $query->whereRaw('NOT EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS_PROFIL_USAHA"."USER_ID")');
              $report_name = $report_name.' - Belum ada Rekomendasi';
            }
            
          }
          
          $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
            'jenis_usaha',
            'nama_lengkap_perusahaan',
            'modal_usaha',
            'mulai_beroperasi',
            'profil_peserta.nik',
            'profil_peserta.nama',
          ]);
          
          
          
          $requestSearchQuery = new RequestSearchQueryOracle($request, $query);
          $mapping = $query->get()->map(function ($row) {
            
            if($row->nama_pelatihan != null){
              $list_pelatihan = $row->nama_pelatihan;
              $status_pelatihan = 'SUDAH';
            }else{
              $list_pelatihan = '';
              $status_pelatihan = 'BELUM';
            }
            /*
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
            */
            return [
              'NIK' => $row->nik,
              'Nama Peserta' => $row->nama,
              'Telepon Peserta' => $row->nomor_whatsapp,
              'Punya usaha' => $row->id_profil_usaha ? 'SUDAH' : "BELUM",
              'Terverifikasi' => $row->verifikasi ? 'SUDAH' : "BELUM",
              'Jenis Usaha' => $row->jenis_usaha,
              'Nama Komersil' => $row->nama_komersil,
              'Rekomendasi' => $status_pelatihan,
              'Hasil Rekomendasi' => $list_pelatihan,
              'Alamat Peserta' => $row->alamat,
              'Kecamatan' => $row->kecamatan,
              'Nama SKPD' => $row->nama_skpd,
            ];
            
          });
          
          
          
          $data = $requestSearchQuery->result([
            'users.id as user_id',
            'profil_peserta.nik',
            'profil_peserta.nama',
            'profil_peserta.email',
            'users_reaktivasi.nomor_whatsapp',
            'users_profil_usaha.id as id_profil_usaha',
            'users_profil_usaha.jenis_usaha',
            'users_profil_usaha.nama_lengkap_perusahaan',
            'users_profil_usaha.modal_usaha',
            'users_profil_usaha.mulai_beroperasi',
            'users_profil_usaha.verifikasi',
            'users_profil_usaha.created_at',
            'users_profil_usaha.updated_at',
            'users.profil_id',
            'profil_peserta.id',
          ]);
          
          // dd($mapping);
          
          if($request->exportData == 'true'){
            return $requestSearchQuery->fastExport($mapping, $report_name);
          }else{
            // return RekomendasiPesertaResource::collection($data);
            return $data;
          }
          
        }
        
        /**
        * export list data dashborad verifikasi
        */
        public function exportListReaktivasi(Request $request) {
          $profil = auth()->user()->profil;
          $skpd = optional(auth()->user()->profil)->skpd;
          if ($skpd) {
            $kode_skpd = $skpd->kode;
          }
          
          $query = ProfilPeserta::with('user.rekomendasiPeserta')
          ->select([
            'profil_peserta.nik',
            'profil_peserta.nama',
            'users_reaktivasi.nomor_whatsapp',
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
                'Telepon Peserta' => $row->nomor_whatsapp,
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
          
          
          
        }
        
        
        
        