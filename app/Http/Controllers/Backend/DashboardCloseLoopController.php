<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Models\PasarJaya;
use App\Models\PesertaProfilUsaha;
use App\Models\Skpd;
use App\Repositories\DashboardCloseLoopExportRepository;
use App\Repositories\DashboardCloseLoopRepository;

class DashboardCloseLoopController extends BackendController
{
  protected $dashboard, $custom;

  public function __construct(DashboardCloseLoopRepository $dashboard, DashboardCloseLoopExportRepository $custom)
  {
    $this->dashboard = $dashboard;
    $this->custom = $custom;
  }

  public function statisticCloseloop(Request $request)
  {
    $tahun = $request->tahun;

    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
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
      $result = $this->dashboard->getStatisticCloseLoop($kode_skpd, $request->tahun);
      return $result;
    });
    // dd($data);
    return response()->json($data);
  }

  public function tableCloseLoopTrxPerBulan(Request $request)
  {
    $tahun = $request->tahun;
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getCloseLoopTrxPerBulan($kode_skpd, $tahun);
    return response()->json($data);
  }

  public function tableCloseLoopTrxNilaiPerbulan(Request $request)
  {
    $skpd = null;
    $tahun = $request->tahun;

    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
    $data = $this->dashboard->getCloseLoopNilaiTrxPerBulan($kode_skpd, $tahun);

    return response()->json($data);
  }

  public function getGeraiTrxTop($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    // $cache_key = PasarJaya::CACHE_TAG . '-toptrxgerai-' . $tahun;
    // if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
    //   $cache_key = PasarJaya::CACHE_TAG . '-toptrxgerai-' . $tahun . $kode_skpd;
    // }
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([PasarJaya::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $query = \DB::connection(config('database.replica'))->table('pasarjaya_cl');

      $query = $query->select([
        'pasarjaya_cl.toko',
        \DB::raw('sum(pasarjaya_cl.debit + pasarjaya_cl.cash) jumlah'),
        \DB::raw('sum(pasarjaya_cl.qty) transaksi')
      ]);

      $query = $query
        ->leftjoin('profil_peserta', 'profil_peserta.nik', 'pasarjaya_cl.ktp')
        ->leftjoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', 'profil_peserta.id')
        ->leftjoin('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id');

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }

      if ($tahun == 'all') {
        $query = $query
          ->orderBy('transaksi', 'max')
          ->groupBy('pasarjaya_cl.toko')
          ->limit(5)
          ->get();
      } else {
        $query = $query
          ->where('tahun', $tahun)
          ->orderBy('transaksi', 'max')
          ->groupBy('pasarjaya_cl.toko')
          ->limit(5)
          ->get();
      }


      $result = $query->map(function ($q) {
        return [
          'toko' => $q->toko ? $q->toko : 'Lainnya',
          'transaksi' => $q->transaksi ? $q->transaksi : 0,
          'jumlah' => $q->jumlah ? $q->jumlah : 0
        ];
      });
      return $result;
    // });

    // return $data;
  }

  public function nilaiTrxSkpd($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    // $cache_key = PasarJaya::CACHE_TAG . '-trxSkpd-' . $tahun;
    // if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
    //   $cache_key = PasarJaya::CACHE_TAG . '-trxSkpd-' . $tahun . $kode_skpd;
    // }
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([PasarJaya::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG, Skpd::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $query = \DB::connection(config('database.replica'))->table('pasarjaya_cl');

      $query = $query->select([
        'ref_skpd.id',
        \DB::raw('sum(pasarjaya_cl.debit + pasarjaya_cl.cash) jumlah')
      ]);

      $query = $query
        ->leftjoin('profil_peserta', 'profil_peserta.nik', 'pasarjaya_cl.ktp')
        ->leftjoin('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id')
        ->leftjoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', 'profil_peserta.id');

      if (!empty($kode_skpd)) {
        $kodeSkpd = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $kodeSkpd);
        }
      }

      if ($tahun == 'all') {
        $query = $query
          ->orderBy('jumlah')
          ->groupBy('ref_skpd.id')
          ->get();
      } else {
        $query = $query
          ->where('tahun', $tahun)
          ->orderBy('jumlah')
          ->groupBy('ref_skpd.id')
          ->get();
      }
      $allskpd = $this->getSkpdActive($kode_skpd);
      $allskpd->each(function ($item, $key) use ($query, &$result) {

        $where = $query->whereIn('id',  $item['all_ids']);
        $kode_skpd = $item['kode_skpd'];
        $result[$key]['kode_skpd'] = $kode_skpd;
        $result[$key]['nama_skpd'] = $item['akronim'];
        $result[$key]['jumlah'] = $where->sum('jumlah');
        $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);
      });

      return $result;
    // });

    // return $data;
  }

  public function trxTopProduct($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    // dd($kode_skpd)

    // $cache_key = PasarJaya::CACHE_TAG . '-topTrxProduct-' . $tahun;
    // if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
    //   $cache_key = PasarJaya::CACHE_TAG . '-topTrxProduct-' . $tahun . $kode_skpd;
    // }
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([PasarJaya::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $query = \DB::connection(config('database.replica'))->table('pasarjaya_cl');

      $query = $query->select([
        'pasarjaya_cl.material',
        'pasarjaya_cl.toko',
        \DB::raw('sum(pasarjaya_cl.debit + pasarjaya_cl.cash) jumlah'),
        \DB::raw('sum(pasarjaya_cl.qty) transaksi')
      ]);

      $query = $query
        ->leftjoin('profil_peserta', 'profil_peserta.nik', 'pasarjaya_cl.ktp')
        ->leftjoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', 'profil_peserta.id')
        ->leftjoin('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id');

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }

      if ($tahun == 'all') {
        $query = $query
          ->orderBy('transaksi', 'max')
          ->groupBy('pasarjaya_cl.material', 'pasarjaya_cl.toko')
          ->limit(5)
          ->get();
      } else {
        $query = $query
          ->where('tahun', $tahun)
          ->orderBy('transaksi', 'max')
          ->groupBy('pasarjaya_cl.material', 'pasarjaya_cl.toko')
          ->limit(5)
          ->get();
      }


      $result = $query->map(function ($q) {
        return [
          'material' => $q->material ? $q->material : 'Lainnya',
          'transaksi' => $q->transaksi ? $q->transaksi : 0,
          'jumlah' => $q->jumlah ? $q->jumlah : 0
        ];
      });
      // dd($result);
      return $result;
    // });

    // return $data;
  }

  public function trxSkpd($tahun)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    // $cache_key = PasarJaya::CACHE_TAG . '-ttltrxskpd-' . $tahun;
    // if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
    //   $cache_key = PasarJaya::CACHE_TAG . '-ttltrxskpd-' . $tahun . $kode_skpd;
    // }
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([PasarJaya::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG, Skpd::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($tahun, $kode_skpd) {
      $query = \DB::connection(config('database.replica'))->table('pasarjaya_cl');

      $query = $query->select([
        'ref_skpd.id',
        \DB::raw("count(pasarjaya_cl.id) jumlah")
      ]);

      $query = $query
        ->leftjoin('profil_peserta', 'profil_peserta.nik', 'pasarjaya_cl.ktp')
        ->leftjoin('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id')
        ->leftjoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', 'profil_peserta.id');

      if (!empty($kode_skpd)) {
        $kodeSkpd = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $kodeSkpd);
        }
      }

      if ($tahun == 'all') {
        $query = $query
          ->groupBy('ref_skpd.id')
          ->get();
      } else {
        $query = $query
          ->where('tahun', $tahun)
          ->groupBy('ref_skpd.id')
          ->get();
      }

      $allskpd = $this->getSkpdActive($kode_skpd);
      $allskpd->each(function ($item, $key) use ($query, &$result) {
        // dd($result);

        $where = $query->whereIn('id',  $item['all_ids']);
        $kode_skpd = $item['kode_skpd'];
        $result[$key]['kode_skpd'] = $kode_skpd;
        $result[$key]['nama_skpd'] = $item['akronim'];
        $result[$key]['jumlah'] = $where->sum('jumlah');
        $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);
      });

      return $result;
    // });

    // return $data;
  }


  public function exportCloseloop(Request $request)
  {
    $params = decrypt_params($request->params);
    $data = $this->dashboard->exportCloseloop($params);
    return $this->exportExcel(
      $data,
      'dashboard_closeloop_' . '_' . $params['tahun']
    );
  }

  public function exportDataByTopProduk(Request $request)
  {
    $params = decrypt_params($request->params);
    $data = $this->dashboard->exportTopProduk($params);
    return $this->exportExcel(
      $data,
      'dashboard_closeloop_' . '_' . $params['tahun']
    );
  }

}
