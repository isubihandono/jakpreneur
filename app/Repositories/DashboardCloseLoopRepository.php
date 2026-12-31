<?php

namespace App\Repositories;
use App\Http\Controllers\Backend\BackendController;
use App\Model\PasarJaya;
use Illuminate\Support\Facades\DB;


class DashboardCloseLoopRepository extends BackendController
{

  public function getCloseLoop($kode_skpd = '', $tahun)
  {
    $skpd = $this->pivotSkpdCloseLoop($kode_skpd, $tahun);
    return $skpd;
  }

  public function getNilaiTrxCloseLoop($kode_skpd = '', $tahun)
  {
    $skpd = $this->pivotSkpdNilaiCloseLoop($kode_skpd, $tahun);
    return $skpd;
  }

  public function getStatisticCloseLoop($kode_skpd = '', $tahun)
  {
    if ($tahun == "2018") {
      $closeLoop = $this->closeLoopTrxPra($kode_skpd, $tahun);
      $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
        $res[$m] = date('M', mktime(0, 0, 0, $m, 10));
        return $res;
      }));

      $output = $bulan->map(function ($bln, $key) use ($closeLoop) {
        $pra = $closeLoop->where('month', $key)->sum('nilai');

        return [
          'tahun' => $bln,
          'jumlah' => $pra
        ];
      });
      return $output->values();
    }

    $result = $this->closeLoopStatistic($kode_skpd, $tahun);

    return $result;
  }

  public function closeLoopStatistic($kode_skpd, $tahun)
  {
    $years = collect(explode(',', $tahun));

    $query = DB::connection(config('database.replica'))->table('pasarjaya_cl');
    $query = $query->select(
      config('database.default') == 'mysql' ? \DB::raw("bulan as bulan") : \DB::raw("bulan as bulan"),
      config('database.default') == 'mysql' ? \DB::raw("(tahun AS tahun") : \DB::raw("tahun AS tahun"),
      'profil_peserta.active',
      \DB::raw("SUM(pasarjaya_cl.debit + pasarjaya_cl.cash) total")
    )
      ->join('profil_peserta', 'profil_peserta.nik', '=', 'pasarjaya_cl.ktp')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->where('profil_peserta.active', 1)
      ->groupBy('bulan', 'tahun', 'profil_peserta.active')
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'where' : 'orWhere';
          $q->$where(config('database.default') == 'mysql' ? \DB::raw("pasarjaya_cl.tahun") : \DB::raw("pasarjaya_cl.tahun"), $value);
        }
      });


    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    // dd(auth()->user()->isKasatpel);
    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $query = $query->get();
    $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
      return $res;
    }));
    $result = $years->map(function ($year) use ($query, $bulan) {
      $months = $query->where('tahun', $year);

      $output = $bulan->map(function ($month, $key) use ($year, $months) {
        $total = $months->where('bulan', $key)->sum('total');
        return [
          'bulan' => $month,
          'tahun' => $year,
          'jumlah' => $total
        ];
      });
      // dd($output);

      return $output->values();
    });


    return $result;
  }

  public function closeLoopTrxPra($kode_skpd, $tahun)
  {
    $closeLoop = new ModelsPasarJaya();
    $closeLoop->setConnection(config('database.replica'));
    $select = config('database.default') == 'mysql' ? [
      \DB::raw('tahun as tahun'),
      \DB::raw("bulan' as bulan"),
      \DB::raw("bulan as month"),
      \DB::raw("tahun AND bulan as thbl"),
      \DB::raw('sum(cash) as nilai')
    ] : [
      \DB::raw('tahun as tahun'),
      \DB::raw("bulan as bulan"),
      \DB::raw("bulan as month"),
      \DB::raw("bulan AND tahun, thbl"),
      \DB::raw('sum(nilai) as nilai')
    ];
    $closeLoop = $closeLoop->select($select);

    $closeLoop = $closeLoop
      ->join('profil_peserta', 'profil_peserta.nik', 'pasarjaya_cl.ktp')
      ->join('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id')
      ->where('profil_preserta.active', 1);

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $closeLoop = $closeLoop->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $groupby = config('database.default') == 'mysql' ? ['tahun', 'bulan', 'thbl'] : [
      \DB::raw('EXTRACT(YEAR FROM tanggal_input)'),
      \DB::raw("TO_CHAR(tanggal_input, 'MONTH')"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM')"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM-YYYY')")
    ];
    $closeLoop = $closeLoop->orderBy('thbl', 'asc');
    $closeLoop = $closeLoop->groupBy($groupby);
    $closeLoop = $closeLoop->get();
    return $closeLoop;
  }

  public function getCloseLoopTrxPerBulan($kode_skpd = '', $tahun)
  {
    $allSkpd = $this->getSkpdActive($kode_skpd);
    $closeLoop = $this->getCloseLoop($kode_skpd, $tahun);
    $result = [];
    $allSkpd->each(function($item, $key) use ($closeLoop, &$result, $tahun) {
      $where = $closeLoop->whereIn('id_skpd',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_trx'] = $where->sum('total');
      $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);

      collect(range(1, 12))->each(function ($mon) use ($where, &$result, $key) {
        $month = str_pad($mon, 2, "0", STR_PAD_LEFT);
        $monthText = strtolower(strftime("%B", mktime(0, 0, 0, $month, 10)));
        $result[$key][$monthText] = $where->sum($monthText);
        return $result;
      });
      return $result;
    });
    return $result;
  }

  public function getAditionalQuery($tahun)
  {

    $months = collect(array_reduce(range(1, 12), function ($res, $m) use ($tahun) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = \DB::raw("count(distinct (case when pasarjaya_cl.tahun =" . $tahun . " AND pasarjaya_cl.bulan =" . $m . " then pasarjaya_cl.id else NULL end)) as " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
      // $res[$month] = \DB::raw("count(CASE WHEN to_char(V_TRANSACTION_REPORT.bulan ) = " . $month . " THEN pasarjaya_cl.id END), 0) AS " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");

      return $res;
    }));
    $extend = implode(', ', $months->toArray());

    return $extend;
  }
  public function getAditionalQueryYearAll($tahun)
  {

    $months = collect(array_reduce(range(1, 12), function ($res, $m) use ($tahun) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = \DB::raw("count(distinct (case when pasarjaya_cl.bulan =" . $m . " then pasarjaya_cl.id else NULL end)) as " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
      // $res[$month] = \DB::raw("count(CASE WHEN to_char(V_TRANSACTION_REPORT.bulan ) = " . $month . " THEN pasarjaya_cl.id END), 0) AS " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");

      return $res;
    }));
    $extend = implode(', ', $months->toArray());

    return $extend;
  }

  public function getAditionalCountQuery($tahun)
  {
    $months = collect(array_reduce(range(1, 12), function ($res, $m) use ($tahun) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = \DB::raw("sum(distinct (case when pasarjaya_cl.tahun =" . $tahun . " AND pasarjaya_cl.bulan =". $m . " then pasarjaya_cl.cash + pasarjaya_cl.debit else NULL end)) as " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
      return $res;
    }));
    $extend = implode(', ', $months->toArray());

    return $extend;
  }

  public function getAditionalCountQueryYearAll($tahun)
  {
    $months = collect(array_reduce(range(1, 12), function ($res, $m) use ($tahun) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = \DB::raw("sum(distinct (case when pasarjaya_cl.bulan =" . $m . " then pasarjaya_cl.cash + pasarjaya_cl.debit else NULL end)) as " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
      return $res;
    }));
    $extend = implode(', ', $months->toArray());

    return $extend;
  }

  public function pivotSkpdCloseLoop($kode_skpd = '', $tahun)
  {
    $subQuery = $this->getAditionalQuery($tahun);

    $peserta_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      'ref_skpd.id as id_skpd',
      \DB::raw("count(distinct pasarjaya_cl.ktp) as total"),
      \DB::raw($subQuery),
    ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->where('ref_skpd.active', true)
      ->where('ref_kelompok_sasaran.active', 1)
      ->where('profil_peserta.active', 1)
      ->where('profil_peserta.is_have_usaha', 1)
      ->leftJoin('pasarjaya_cl', function ($skpd) use ($tahun) {
        $skpd->on('pasarjaya_cl.ktp', '=', 'profil_peserta.nik')
          ->where(\DB::raw("pasarjaya_cl.tahun"), $tahun);
      })
      ->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      });

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      // $skpd_ids = $this->getSkpdActive($kode_skpd);
      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
    }

    if ($tahun =='all') {
      # code...
     $getYearAll = $this->getAditionalQueryYearAll($tahun);

    $peserta_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      'ref_skpd.id as id_skpd',
      \DB::raw("count(distinct pasarjaya_cl.ktp) as total"),
      \DB::raw($getYearAll),
    ])
      ->join('pasarjaya_cl', 'pasarjaya_cl.ktp', '=', 'profil_peserta.nik')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->where('ref_skpd.active', true)
      ->where('ref_kelompok_sasaran.active', 1)
      ->where('profil_peserta.active', 1)
      ->where('profil_peserta.is_have_usaha', 1)
      ->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      });
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_skpd = $peserta_skpd->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_skpd = $peserta_skpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $peserta_skpd = $peserta_skpd
    ->groupBy([
      'ref_skpd.id',
    ])
    ->get();


    // dd($peserta_skpd);
    return $peserta_skpd;
  }

  public function pivotSkpdNilaiCloseLoop($kode_skpd = '', $tahun = '')
  {
    $subQuery = $this->getAditionalCountQuery($tahun);

    $peserta_skpd = \DB::connection(config('database.replica'))
                    ->table('profil_peserta')
                    ->select([
                      'ref_skpd.id as id_skpd',
                      'pasarjaya_cl.id',
                      \DB::raw("count(pasarjaya_cl.id) as total"),
                      \DB::raw($subQuery)
                    ])
                    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
                    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                    ->leftJoin('pasarjaya_cl', function ($skpd) use ($tahun) {
                      $skpd->on('pasarjaya_cl.ktp', '=', 'profil_peserta.nik')
                        ->where(\DB::raw("pasarjaya_cl.tahun"), $tahun);
                    })
                    ->where('ref_skpd.active', true)
                    ->where('ref_kelompok_sasaran.active', 1)
                    ->where('profil_peserta.active', 1)
                    ->where('profil_peserta.is_have_usaha', 1)
                    ->whereNotIn('profil_peserta.id', function ($q) {
                      $q->select('peserta_id')->from('peserta_pelatihan_antrians');
                    });

                    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
                      $skpd_ids = $this->mappingSkpd($kode_skpd);
                      // $skpd_ids = $this->getSkpdActive($kode_skpd);
                      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
                    }

                    if ($tahun == 'all') {
                    $subQueryYearAll = $this->getAditionalCountQueryYearAll($tahun);

                    $peserta_skpd = \DB::connection(config('database.replica'))
                    ->table('profil_peserta')
                    ->select([
                      'ref_skpd.id as id_skpd',
                      'pasarjaya_cl.id',
                      \DB::raw("count(pasarjaya_cl.id) as total"),
                      \DB::raw($subQueryYearAll)
                    ])
                      ->join('pasarjaya_cl', 'pasarjaya_cl.ktp', '=', 'profil_peserta.nik')
                      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
                      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                      ->where('ref_skpd.active', true)
                      ->where('ref_kelompok_sasaran.active', 1)
                      ->where('profil_peserta.active', 1)
                      ->where('profil_peserta.is_have_usaha', 1)
                      ->whereNotIn('profil_peserta.id', function ($q) {
                        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
                      });
                    }

                    if (auth()->user()->isKasatpel()) {
                      $kasatpel_id = optional(auth()->user()->profil)->id;
                      $peserta_skpd = $peserta_skpd->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')->where("profil_pendamping.kasatpel_id", $kasatpel_id);
                    }

                    if (auth()->user()->isPendamping()) {
                      $pendamping_id = optional(auth()->user()->profil)->id;
                      $peserta_skpd = $peserta_skpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
                    }

                    $peserta_skpd = $peserta_skpd
                    ->groupBy([
                      'ref_skpd.id',
                      'pasarjaya_cl.id'
                    ])
                    ->get();
                    // dd($peserta_skpd);
    return $peserta_skpd;
  }

  public function getCloseLoopNilaiTrxPerBulan($kode_skpd = '', $tahun)
  {
    $allSkpd = $this->getSkpdActive($kode_skpd);
    $closeLoop = $this->getNilaiTrxCloseLoop($kode_skpd, $tahun);
    $result = [];
    $allSkpd->each(function($item, $key) use ($closeLoop, &$result, $tahun) {
      $where = $closeLoop->whereIn('id_skpd', $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_trx'] = $where->sum('total');
      $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);

        collect(range(1, 12))->each(function ($mon) use ($where, &$result, $key) {
        $month = str_pad($mon, 2, "0", STR_PAD_LEFT);
        $monthText = strtolower(strftime("%B", mktime(0, 0, 0, $month, 10)));
        $result[$key][$monthText] = $where->sum($monthText);
        return $result;
      });
      return $result;
    });
   return $result;
  }

  public function exportQuery($tahun)
  {
    $extend = $this->getAditionalQuery($tahun);
    $closeloop_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      'pasarjaya_cl.id',
      'pasarjaya_cl.ktp',
      'pasarjaya_cl.nama_anggota',
      'peserta_profil_usaha.nama_usaha',
      'ref_jenis_usaha.nama AS jenis_usaha',
      'peserta_profil_usaha.alamat_usaha',
      'peserta_profil_usaha.ponsel AS nomer_tlp',
      'profil_pendamping.nama AS nama_pendamping',
      'profil_kasatpel.nama AS nama_kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kecamatan.nama as wilayah',
      \DB::raw($extend),
      'pasarjaya_cl.toko as gerai',
      'pasarjaya_cl.tanggal',
      'pasarjaya_cl.bulan',
      'pasarjaya_cl.tahun',
      \DB::raw("sum(pasarjaya_cl.debit + pasarjaya_cl.cash) total")
    ])
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_profil_usaha.jenis_usaha')
    ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'peserta_profil_usaha.kecamatan_id')
      ->join(
        'pasarjaya_cl',
        function ($skpd) use ($tahun) {
          $skpd->on('pasarjaya_cl.ktp', '=', 'profil_peserta.nik')
            ->where(\DB::raw("pasarjaya_cl.tahun"), $tahun);
      })
        ->where('ref_skpd.active', true)
        ->where('ref_kelompok_sasaran.active', 1)
        ->where('profil_peserta.active', 1)
        ->where('profil_peserta.is_have_usaha', 1)
        ->whereNotIn('profil_peserta.id', function ($q) {
          $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      });

      if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $closeloop_skpd = $closeloop_skpd->whereIn('ref_skpd.id', $skpd_ids);
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $closeloop_skpd = $closeloop_skpd->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $closeloop_skpd = $closeloop_skpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      $closeLoop = $closeloop_skpd
        ->groupBy([
          'pasarjaya_cl.id',
          'pasarjaya_cl.ktp',
          'pasarjaya_cl.nama_anggota',
          'peserta_profil_usaha.nama_usaha',
          'ref_jenis_usaha.nama',
          'peserta_profil_usaha.alamat_usaha',
          'peserta_profil_usaha.ponsel',
          'profil_pendamping.nama',
          'profil_kasatpel.nama',
          'ref_skpd.nama',
          'ref_kecamatan.nama',
          'pasarjaya_cl.toko',
          'pasarjaya_cl.tanggal',
          'pasarjaya_cl.bulan',
          'pasarjaya_cl.tahun',
        ])
        ->get();
        // dd($closeLoop);
      return $closeLoop;
  }

  public function exportCloseloop($params)
  {
    $tahun = $params['tahun'];
    $kode_skpd = $params['kode_skpd'];
    $closeLoop = $this->exportQuery($tahun);
    // dd($closeLoop);
    foreach ($closeLoop as $data) {
       yield collect([
        'NIK' => $data->ktp,
        'Nama Anggota' => $data->nama_anggota,
        'Nama Usaha' => $data->nama_usaha,
        'Jenis Usaha' => $data->jenis_usaha,
        'Alamat Usaha' => $data->alamat_usaha,
        'Nomer Tlp' => $data->nomer_tlp,
        'Nama Pendamping' => $data->nama_pendamping,
        'Nama Kasatpel' => $data->nama_kasatpel,
        'SKPD' => $data->skpd,
        'Wilayah' => $data->wilayah,
        'Nilai Transaksi' => $data->total,
        'Januari' => $data->january,
        "Februari" => $data->february,
        "Maret" => $data->march,
        "April" => $data->april,
        "Mei" => $data->may,
        "Juni" => $data->june,
        "Juli" => $data->july,
        "Agustus" => $data->august,
        "September" => $data->september,
        "Oktober" => $data->october,
        "November" => $data->november,
        "Desember" => $data->december,
        'Gerai' => $data->gerai,
        'Tanggal Transaksi' => $data->tanggal,
        'Bulan Transaksi' => $data->bulan,
        'Tahun Transaksi' => $data->tahun,
      ]);
    }
  }


  public function exportDataTopProduk($tahun)
  {
    $extend = $this->getAditionalQuery($tahun);
    $closeloop_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      'pasarjaya_cl.id',
      'pasarjaya_cl.toko as nama_gerai',
      'pasarjaya_cl.tanggal as tanggal_transaksi',
      'pasarjaya_cl.bulan as bulan_transaksi',
      'pasarjaya_cl.tahun as tahun_transaksi',
      'pasarjaya_cl.material as nama_produk',
      'pasarjaya_cl.qty as quantity_produk',
      'pasarjaya_cl.satuan',
      'pasarjaya_cl.harga_normal',
      'pasarjaya_cl.diskon',
      'pasarjaya_cl.harga_transaksi',
      \DB::raw($extend),
      \DB::raw("sum(pasarjaya_cl.debit + pasarjaya_cl.cash) total")
    ])

      // ->join('profil_peserta', 'profil_peserta.nik', '=', 'pasarjaya_cl.ktp')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      // ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
      ->join(
        'pasarjaya_cl',
        function ($skpd) use ($tahun) {
          $skpd->on('pasarjaya_cl.ktp', '=', 'profil_peserta.nik')
          ->where(\DB::raw("pasarjaya_cl.tahun"), $tahun);
        }
      )
      ->where('ref_skpd.active', true)
      ->where('ref_kelompok_sasaran.active', 1)
      ->where('profil_peserta.active', 1)
      ->where('profil_peserta.is_have_usaha', 1)
      ->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      });

    $closeloop_skpd = $closeloop_skpd
      ->groupBy([
      'pasarjaya_cl.id',
      'pasarjaya_cl.toko',
      'pasarjaya_cl.tanggal',
      'pasarjaya_cl.bulan',
      'pasarjaya_cl.tahun',
      'pasarjaya_cl.material',
      'pasarjaya_cl.qty',
      'pasarjaya_cl.satuan',
      'pasarjaya_cl.harga_normal',
      'pasarjaya_cl.diskon',
      'pasarjaya_cl.harga_transaksi',
      ])
      ->get();
    // dd($closeloop_skpd);
    return $closeloop_skpd;
  }

  public function exportTopProduk($params)
  {
    // dd($params);
    $tahun = $params['tahun'];
    $topSalesProduct = $this->exportDataTopProduk($tahun);

    // note : untuk debuging export foireach diberikan komen
    // dd($topSalesProduct);

    foreach ($topSalesProduct as $data) {
      yield collect([
        'Nama Gerai' => $data->nama_gerai,
        'Tanggal transaksi' => $data->tanggal_transaksi,
        'Bulan transaksi' => $data->bulan_transaksi,
        'Tahun transaksi' => $data->tahun_transaksi,
        'Nama Produk' => $data->nama_produk,
        'Satuan' => $data->satuan,
        'Harga Normal' => $data->harga_normal,
        'Dison Close Loop' => $data->diskon,
        'Harga Transaksi' => $data->harga_transaksi,
        // 'Total' => $data->total,
        'Januari' => $data->january,
        "Februari" => $data->february,
        "Maret" => $data->march,
        "April" => $data->april,
        "Mei" => $data->may,
        "Juni" => $data->june,
        "Juli" => $data->july,
        "Agustus" => $data->august,
        "September" => $data->september,
        "Oktober" => $data->october,
        "November" => $data->november,
        "Desember" => $data->december,
      ]);
    }
  }
}
?>
