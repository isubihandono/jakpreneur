<?php

namespace App\Http\Controllers\Backend;

use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\PesertaKelompokSasaran;

class BackendController extends Controller
{
    /**
     * Show admin home.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        return view('backend.home');
    }

    protected function redirectResponse(Request $request, $message, $type = 'success', $data=null)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'status'  => $type,
                'message' => $message,
                'data' => $data,
            ]);
        }

        return redirect()->back()->with("flash_{$type}", $message);
    }

    // ambil peserta kelompok sasaran yg active saja
    public function getPKS($kode_skpd = null, $tahun = null)
    {
      // $pks = \DB::connection(config('database.replica'))->table('peserta_kelompok_sasaran')
      $pks = (new PesertaKelompokSasaran())->setConnection(config('database.replica'))
      ->select([
        'peserta_kelompok_sasaran.peserta_id',
        'peserta_kelompok_sasaran.id',
        'peserta_kelompok_sasaran.kelompok_sasaran_id',
        'peserta_kelompok_sasaran.pendamping_id',
        'peserta_kelompok_sasaran.periode'
      ])
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kelompok_sasaran.peserta_id');

      if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
        $pks = $pks->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', function ($skpd) {
          $skpd->on('ref_skpd.id', '=', 'profil_peserta.skpd_id');
        });

        if (!auth()->user()->is_super_admin) {
          $skpd_ids = $this->mappingSkpd($kode_skpd);
          if (auth()->user()->profil->skpd->id_induk != 0) {
            $pks = $pks->whereIn('ref_skpd.id', $skpd_ids);
          }
        }
      }

      if (auth()->user()) {
        if (auth()->user()->isKasatpel()) {
          $kasatpel_id = optional(auth()->user()->profil)->id;
          $pks = $pks->where("profil_pendamping.kasatpel_id", $kasatpel_id);
        }
        if (auth()->user()->isPendamping()) {
          $pendamping_id = optional(auth()->user()->profil)->id;
          $pks = $pks->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
        }
      }

      if ($tahun != 'all' && $tahun != null) {
        $pks = $pks->where('peserta_kelompok_sasaran.periode', $tahun);
      }

      $pks = $pks->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      });

      $pks = $pks->where('profil_peserta.active', true)
      ->groupBy([
        'peserta_kelompok_sasaran.peserta_id',
        'peserta_kelompok_sasaran.id',
        'peserta_kelompok_sasaran.kelompok_sasaran_id',
        'peserta_kelompok_sasaran.pendamping_id',
        'peserta_kelompok_sasaran.periode'
      ]);

      return $pks;
    }

    public function mappingByKode($kode_skpd) {
      $skpd = Skpd::whereIn('kode', $kode_skpd)->get();
      return [
        'id' => $skpd->pluck('id'),
        'id_induk' => $skpd->pluck('id_induk'),
      ];
    }

    // get id & id induk by id/id induk
    public function mappingById($id_skpd, $is_skpd = false) {
      $id = $is_skpd ? 'id_induk' : 'id';
      $skpd = Skpd::whereIn($id, $id_skpd)->get();
      return [
        'id' => $skpd->pluck('id'),
        'id_induk' => $skpd->pluck('id_induk'),
      ];
    }

    public function mappingSkpd($kode_skpd, $includeSudin = true) {
      $skpd = Skpd::where('kode', $kode_skpd)->latest('id')->first();
      if (!$skpd) abort(403, 'Skpd tidak ditemukan!');

      $kode = !empty(trim($skpd->kode_lama))
      ? array_map(function($s){ return trim($s);}, explode(",", optional($skpd)->kode_lama)) //jika punya kode lama
      : [$skpd->kode_baru]; //jika punya kode baru

      $res = [
        'id' => $skpd->id,
        'id_induk' => $skpd->id_induk,
        'lama_baru' => collect($this->mappingByKode($kode))->flatten(1),
      ];
     
      $unique = collect($res)->flatten(1)->filter(function($d){ return $d !== 0;})->unique()->sort()->values();
      // jika skpd maka dapatkan id sudinnya
      if($skpd->is_skpd && $includeSudin) {
        $sudin = collect($this->mappingById($unique, true))->flatten(1)->filter(function($d){ return $d !== 0;})->unique()->sort()->values();
        return $sudin;
      }

      return collect($unique);
    }

    public function mappingCheck(Request $request) {
      // sample 21101101, 11701101
      $kode = $request->kode_skpd;
      $tahun = (($request->has('tahun') && $request->tahun)) ? $request->tahun : null;
      $mapping = $this->mappingSkpd($kode);
      $result = ($request->has('details') && (bool)$request->details) ? $this->detailSkpd($kode, $mapping, $tahun) : $mapping;
      return $result;
    }

    public function detailSkpd($kode, $id, $tahun) {
      $source = Skpd::where('kode', $kode)
      ->when($tahun, function ($query) use ($tahun){
        $query->where('tahun_aktif', $tahun);
      })
      ->first();

      if($source) {
        $map['source_skpd'] = [
          'id' => $source->id,
          'id_induk' => $source->id_induk,
          'nama' => $source->nama,
          'tahun' => $source->tahun_aktif,
        ];

        $skpds = Skpd::whereIn('id', $id)->get();
        $map['result'] = $skpds->map(function ($skpd, $key) {
          return [
            'id' => $skpd->id,
            'id_induk' => $skpd->id_induk,
            'nama' => $skpd->nama,
            'tahun' => $skpd->tahun_aktif,
          ];
        });

        return $map;
      }

      return response()->json(['status' => false, 'message' => 'SKPD Tidak Ditemukan!.', 'data' => [
        'kode' => (int)$kode,
        'tahun' => (int)$tahun
      ]], 504);
    }

    public function exportExcel($columns, $fileName)
    {
      $currentDate = date('dmY-His');

      return (new FastExcel($columns))->download("$fileName-export-$currentDate.xlsx");
    }

  public function getSkpdActive($kode_skpd)
  {
    $tahun = \Carbon\Carbon::now()->year;
      $skpd = \DB::table('ref_skpd')
      ->select([
        'id',
        'kode',
        'nama',
        // Add Budi 2022-06-27
        'akronim',
        // Add Budi 2022-06-27
        'tahun_aktif',
      ]);
      // jika yg login skpd/ukpd
      if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
        // $profil =  auth()->user()->profil ? auth()->user()->profil->skpd : null;
        $is_skpd = is_skpd($kode_skpd);
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $skpd = $skpd->where(function ($q) use ($is_skpd) {
          if ($is_skpd != 1) {
            $q = $q->orWhere('is_ukpd', 1);
          }
          else {
            $q = $q->where('is_skpd', 1)
            ->orWhere('is_ukpd', 1);
          }
        });
        $skpd = $skpd->where('active', 1)->whereIn('ref_skpd.id', $skpd_ids);
      }
      // jika yg login admin pusat
      else {
        $skpd = $skpd->where('is_skpd', 1);
      }
      $skpd = $skpd->where('tahun_aktif', $tahun)
        ->where('is_organizer', 1)
     // dd(getQueries($skpd));  
        ->get();

      $result = $skpd->map(function ($item) {
        // id beserta sudin2nya
        $id_lama = $this->mappingSkpd($item->kode);
        return [
          'id' => $item->id,
          'kode_skpd' => $item->kode,
          'skpd' => $item->nama,
          // Add Budi 2022-06-27
          'akronim' => $item->akronim,
          // Add Budi 2022-06-27
          'all_ids' => $id_lama,
        ];
      });
      return $result;
    // });
    return $data;
  }

  public function getSubQueryPerMonth($fCondition, $fResult)
  {
    $months = collect(array_reduce(range(1, 12), function ($res, $m) use ($fCondition, $fResult) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = \DB::raw("count(case when to_char( " . $fCondition . " , 'mm' ) = " . $month . " then " . $fResult . " else null end) as " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
      return $res;
    }));
    $months = implode(', ', $months->toArray());
    return $months;
  }

  public function getSubQuerySumPerMonth($fCondition, $fResult)
  {
    $months = collect(array_reduce(range(1, 12), function ($res, $m) use ($fCondition, $fResult) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = \DB::raw("sum(case when to_char( " . $fCondition . " , 'mm' ) = " . $month . " then " . $fResult . " else null end) as " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
      return $res;
    }));
    $months = implode(', ', $months->toArray());
    return $months;
  }
}
