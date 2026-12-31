<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\DashboardIdentifikasiExportRepository;
use App\Repositories\DashboardIdentifikasiRepository;
use Rap2hpoutre\FastExcel\FastExcel;

class DashboardIdentifikasiController extends BackendController
{
  /**
   * @var DashboardIdentifikasiRepository
   */
  protected $dashboard;

  /**
   * @var DashboardIdentifikasiExportRepository
   */
  protected $dashboardExport;

  /**
   * Create a new controller instance.
   *
   * @param \App\Repositories\DashboardIdentifikasiRepository $dashboard
   * @param \App\Repositories\DashboardIdentifikasiExportRepository $dashboardExport
   */
  public function __construct(DashboardIdentifikasiRepository $dashboard, DashboardIdentifikasiExportRepository $dashboardExport)
  {
    $this->dashboard = $dashboard;
    $this->dashboardExport = $dashboardExport;
  }

  // statistik
  public function statistikSudahIdentifikasi(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->sudahIdentifikasi($kode_skpd);
    return response()->json($data);
  }

  public function statistikBelumIdentifikasi(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->belumIdentifikasi($kode_skpd);
    return response()->json($data);
  }

  //pendidikan
  public function pendidikanIdentifikasi(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->pendidikanIdentifikasi($kode_skpd);
    return response()->json($data);
  }

  //tahun bergabung
  public function tahunBergabungIdentifikasi(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->tahunBergabungPeserta($kode_skpd);
    return response()->json($data);
  }

  // get by jenis usaha
  public function jenisUsaha(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->getjenisUsaha($kode_skpd);
    return response()->json($data);
  }

  //get sudah punya usaha atau belum
  public function haveUsaha(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->gethaveUsaha($kode_skpd);
    return response()->json($data);
  }

  // omset
  public function omset(Request $request)
  {
    $tahun = $request->tahun;
    try {
      if (!auth()->user()->is_super_admin) {
        $id = auth()->user()->profil->id;
      }
    } catch (\Throwable $th) {
      //throw $th;
    }

    $data = $this->dashboard->getStatistikOmset($tahun, !auth()->user()->is_super_admin ? $id : null);
    return response()->json($data);
  }

  // Aset
  public function aset(Request $request)
  {
    $tahun = $request->tahun;
    try {
      if (!auth()->user()->is_super_admin) {
        $id = auth()->user()->profil->id;
      }
    } catch (\Throwable $th) {
      //throw $th;
    }

    $data = $this->dashboard->getStatistikAset($tahun, !auth()->user()->is_super_admin ? $id : null);
    return response()->json($data);
  }

  // tenaga_kerja
  public function tenaga_kerja(Request $request)
  {
    $tahun = $request->tahun;
    try {
      if (!auth()->user()->is_super_admin) {
        $id = auth()->user()->profil->id;
      }
    } catch (\Throwable $th) {
      //throw $th;
    }

    $data = $this->dashboard->getStatistikAset($tahun, !auth()->user()->is_super_admin ? $id : null);
    return response()->json($data);
  }

  //pangsa pasar berdasarkan jenis kelamin
  public function psJenisKelamin(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->getPsJenisKelamin($kode_skpd);
    return response()->json($data);
  }

  //pangsa pasar berdasarkan usia
  public function psUsia(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->getPsUsia($kode_skpd);
    return response()->json($data);
  }

  //pangsa pasar berdasarkan ekomoni
  public function psEkomoni(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->getPsEkomoni($kode_skpd);
    return response()->json($data);
  }

  //pangsa pasar yang sudah punya pelaporan keuangan online
  public function psPelaporanKeuangan(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->getPelaporanKeuangan($kode_skpd);
    return response()->json($data);
  }

  //pangsa pasar yang sudah punya e-order
  public function psEorder(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->getEorder($kode_skpd);
    return response()->json($data);
  }

  //pangsa pasar kios bumd
  public function psKiosBumd(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->getKiosBumd($kode_skpd);
    return response()->json($data);
  }

  //pangsa pasar Sarana Prasarana
  public function psSaranaPrasarana(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->getSaranaPrasarana($kode_skpd);
    return response()->json($data);
  }

  //pangsa pasar pemodalan
  public function psPemodalan(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->getPemodalan($kode_skpd);
    return response()->json($data);
  }

  //pangsa pasar peralatan utama
  public function psPeralatanUsaha(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->psPeralatanUsaha($kode_skpd);
    return response()->json($data);
  }

  // pivot skpd
  public function pivotSkpd(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboard->seriesSkpdPeserta($kode_skpd);
    return response()->json($data);
  }

  // pivot ukpd
  public function pivotUkpd(Request $request)
  {
    $skpd = null;
    try {
      $id = auth()->user()->profil->id;
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : $request->skpd;

    $data = $this->dashboard->seriesUkpdPeserta($kode_skpd);
    return response()->json($data);
  }

  // pivot address
  public function addressPeserta($jenis = 'prop', Request $request)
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

    $data = $this->dashboard->pivotAddressPeserta($kode_skpd, $jenis, $filter);
    return response()->json($data);
  }

  // ========================================= EXPORT CONTROLLER ===================================
  public function exportPendidikan(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }

    !auth()->user()->is_super_admin ?? $id = auth()->user()->profil->id;
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardExport->exportByPendidikan($request, $kode_skpd, !auth()->user()->is_super_admin ? $id : null);
    return $this->exportExcel(
      $data,
      'grafik-pendidikan-identifikasi'
    );
  }

  // export by tahun bergabung
  public function exportTahunBergabung(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }

    !auth()->user()->is_super_admin ?? $id = auth()->user()->profil->id;
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardExport->exportByTahunBergabung($request, $kode_skpd, !auth()->user()->is_super_admin ? $id : null);
    return $this->exportExcel(
      $data,
      'grafik-tahun-bergabung-identifikasi'
    );
  }

  // export by jenis usaha
  public function exportJenisUsaha(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }

    !auth()->user()->is_super_admin ?? $id = auth()->user()->profil->id;
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardExport->exportByJenisUsaha($request, $kode_skpd, !auth()->user()->is_super_admin ? $id : null);
    return $this->exportExcel(
      $data,
      'grafik-jenis-usaha-identifikasi'
    );
  }

  // export by status usaha
  public function exportStatusUsaha(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }

    !auth()->user()->is_super_admin ?? $id = auth()->user()->profil->id;
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardExport->exportByStatusUsaha($request, $kode_skpd, !auth()->user()->is_super_admin ? $id : null);
    return $this->exportExcel(
      $data,
      'grafik-status-usaha-identifikasi'
    );
  }

  // export by pangsa pasar jenis kelamin
  public function exportPsJk(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }

    !auth()->user()->is_super_admin ?? $id = auth()->user()->profil->id;
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardExport->exportByPsJk($request, $kode_skpd, !auth()->user()->is_super_admin ? $id : null);
    return $this->exportExcel(
      $data,
      'grafik-ps-jk-identifikasi'
    );
  }

  // export by pangsa pasar usia
  public function exportPsusia(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }

    !auth()->user()->is_super_admin ?? $id = auth()->user()->profil->id;
    $kode_skpd = $skpd ? $skpd->kode : '';

    $data = $this->dashboardExport->exportByPsUsia($request, $kode_skpd, !auth()->user()->is_super_admin ? $id : null);
    return $this->exportExcel(
      $data,
      'grafik-ps-usia-identifikasi'
    );
  }


  public function exportExcel($columns, $fileName)
  {
    $currentDate = date('dmY-His');

    return (new FastExcel($columns))->download("$fileName-export-$currentDate.xlsx");
  }

}
