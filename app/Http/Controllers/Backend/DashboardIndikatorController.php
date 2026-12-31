<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\DashboardIndikatorRepository;
use App\Repositories\DashboardIndikatorExportRepository;

class DashboardIndikatorController extends BackendController
{
  protected $dashboard, $custom;

  public function __construct(DashboardIndikatorRepository $dashboard, DashboardIndikatorExportRepository $custom)
  {
    $this->dashboard = $dashboard;
    $this->custom = $custom;
  }

  public function tableIndikatorOmsetPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorOmsetPerBulan($kode_skpd, $tahun);
    return response()->json($data);
  }

  // Omset Eorder START

  public function tableIndikatorOmsetEorderPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorOmsetEorderPerBulan($kode_skpd, $tahun);
    return response()->json($data);
  }
  public function tableIndikatorNilaiOmsetEorderPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorNilaiOmsetEorderPerBulan($kode_skpd, $tahun);
    return response()->json($data);
  }

  // Omset Eorder END
  public function tableIndikatorNilaiOmsetPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorNilaiOmsetPerBulan($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function tableIndikatorAsetPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorAsetPerBulan($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function tableIndikatorNilaiAsetPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorNilaiAsetPerBulan($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function tableIndikatorTKPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorTkPerBulan($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function tableIndikatorNilaiTKPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorNilaiTkPerBulan($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function exportIndikator(Request $request)
  {
    $params = decrypt_params($request->params);
    $data = $this->dashboard->exportIndikator($params);

   // dd($data);

    return $this->exportExcel(
      $data,
      'dashboard_indikator_'.$params['type'].'_'.$params['tahun']
    );

  }

  // Export Eorder Transaksi Peserta Start
  public function exportIndikatorEorder(Request $request)
  {
    $params = decrypt_params($request->params);
    $data = $this->dashboard->exportIndikatorEorder($params);

    return $this->exportExcel(
      $data,
      'dashboard_indikator_eorder'.$params['type'].'_'.$params['tahun']
    );
  }
  // Export Eorder Transaksi Peserta End

  public function exportIndikatorCustom(Request $request)
  {
    // $params = decrypt_params($request->params);
    $data = $this->custom->exportIndikatorCustom($request);
    return $this->exportExcel(
      $data,
      'dashboard_indikator_custom_'
    );
  }

  public function exportIndikatorNilaiOmsetEorderPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorNilaiOmsetEorderPerBulan($kode_skpd, $tahun);
    return $this->exportExcel(
      $data,
      'Export_Nilai_Omset_'.$tahun
    );
  }

  public function exportIndikatorTransaksiEorderPerBulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getIndikatorOmsetEorderPerBulan($kode_skpd, $tahun);
    return $this->exportExcel(
      $data,
      'Export_Nilai_Transaksi_Eorder_'.$tahun
    );
  }


}
