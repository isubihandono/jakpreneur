<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Tahapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Repositories\DashboardRepository;
use App\Models\PesertaPraPkt;

class DashboardController extends FrontendController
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

    public function byTahapan()
    {
      $data = $this->dashboard->seriesByTahapan();
      return response()->json($data);
    }

    public function byKelompokSasaran()
    {
      $data = $this->dashboard->seriesByKelompokSasaran();
      return response()->json($data);
    }

    public function bySkpd($limit=10)
    {
      $data = $this->dashboard->seriesBySkpd('',$limit);
      return response()->json($data);
    }

    public function byUkpd($skpd)
    {
      $data = $this->dashboard->byUkpd($skpd);
      return response()->json($data);
    }

    public function byGender()
    {
      $data = $this->dashboard->seriesByGender();
      return response()->json($data);
    }

    public function pivotSkpd()
    {
      $data = $this->dashboard->pivotSkpd();
      return response()->json($data);
    }

    public function pivotUkpd($skpd)
    {
      $data = $this->dashboard->pivotUkpd($skpd);
      return response()->json($data);
    }

    public function pivotWilayah($jenis='prop', Request $request)
    {
      $filter = $request->get('filter');
      $data = $this->dashboard->pivotWilayah('',$jenis,$filter);
      return response()->json($data);
    }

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

    // filter tahun
    public function byTahapanTahun($tahun)
    {
      $kode_skpd = '';
      $data = $this->dashboard->seriesByTahapanTahun($kode_skpd,$tahun);
      return response()->json($data);
    }

    public function byTahapanV2($tahun)
    {
      $kode_skpd = '';
      $data = $this->dashboard->seriesByTahapanV2($kode_skpd,$tahun);
      return response()->json($data);
    }

    public function byKelompokSasaranTahun($tahun)
    {
      $kode_skpd = '';
      $data = $this->dashboard->seriesByKelompokSasaranTahun($kode_skpd, $tahun);
      return response()->json($data);
    }

    public function bySkpdTahun($limit = 10, $tahun = '')
    {
      $kode_skpd = '';
      $data = $this->dashboard->seriesBySkpdTahun($kode_skpd, $limit, $tahun);
      return response()->json($data);
    }

    public function byGenderTahun($tahun = '')
    {
      $kode_skpd = '';
      $data = $this->dashboard->seriesByGenderTahun($kode_skpd, $tahun);
      return response()->json($data);
    }

    public function pivotSkpdTahun($tahun)
    {
      $kode_skpd = '';
      $data = $this->dashboard->pivotSkpdTahun($kode_skpd, $tahun);
      return response()->json($data);
    }

    public function pivotWilayahTahun($jenis = 'prop', $tahun = '', Request $request)
    {
      $kode_skpd = '';
      $filter = $request->get('filter');
      $data = $this->dashboard->pivotWilayahTahun($kode_skpd, $jenis, $filter, $tahun);
      return response()->json($data);
    }


}
