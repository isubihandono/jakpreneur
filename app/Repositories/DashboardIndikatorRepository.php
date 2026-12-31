<?php

namespace App\Repositories;

use App\Http\Controllers\Backend\BackendController;
use App\Models\PesertaIndikator;

/**
 * Class EloquentPesertaPraPktRepository.
 */
class DashboardIndikatorRepository extends BackendController
{
  public function getIndikator($kode_skpd = '', $tahun, $type = 'omset') {
    $skpd = $this->pivotSkpdIndikator($kode_skpd, $tahun, $type);
    return $skpd;
  }

  public function getNilaiIndikator($kode_skpd = '', $tahun, $type = 'omset') {
    $skpd = $this->pivotSkpdNilaiIndikator($kode_skpd, $tahun, $type);
    return $skpd;
  }

  // Get Nilai Indikator Eorder START
  public function getNilaiIndikatorEorder($kode_skpd = '', $tahun, $type = 'omset') {
    $skpd = $this->pivotSkpdNilaiIndikatorEorder($kode_skpd, $tahun, $type);
    return $skpd;
  }
  // Get Nilai Indikator Eorder END

  // indikator omset
  public function getIndikatorOmsetPerBulan($kode_skpd = '', $tahun) {
    $allskpd = $this->getSkpdActive($kode_skpd);
    $indikator = $this->getIndikator($kode_skpd, $tahun);
    $result = [];
    $allskpd->each(function($item, $key) use ($indikator, &$result, $tahun) {
      $where = $indikator->whereIn('id_skpd',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_peserta'] = $where->sum('total');
      $result[$key]['is_skpd'] = (boolean) is_skpd($kode_skpd);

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

  // indikator omset Eorder START
  public function getIndikatorEorder($kode_skpd = '', $tahun, $type = 'omset') {
    $skpd = $this->pivotSkpdIndikatorEorder($kode_skpd, $tahun, $type);
    return $skpd;
  }


  public function getIndikatorOmsetEorderPerBulan($kode_skpd = '', $tahun) {
    $allskpd = $this->getSkpdActive($kode_skpd);
    $indikator = $this->getIndikatorEorder($kode_skpd, $tahun);
    $result = [];
    $allskpd->each(function($item, $key) use ($indikator, &$result, $tahun) {
      $where = $indikator->whereIn('id_skpd',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_peserta'] = $where->sum('total');
      $result[$key]['is_skpd'] = (boolean) is_skpd($kode_skpd);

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

  public function getIndikatorNilaiOmsetEorderPerBulan($kode_skpd = '', $tahun) {
    $allskpd = $this->getSkpdActive($kode_skpd);
    $indikator = $this->getNilaiIndikatorEorder($kode_skpd, $tahun);
    $result = [];
    $allskpd->each(function($item, $key) use ($indikator, &$result, $tahun) {
      $where = $indikator->whereIn('id_skpd',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_peserta'] = $where->sum('total');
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


  // Indikator Omset Eorder END

  public function getIndikatorNilaiOmsetPerBulan($kode_skpd = '', $tahun) {
    $allskpd = $this->getSkpdActive($kode_skpd);
    $indikator = $this->getNilaiIndikator($kode_skpd, $tahun);
    $result = [];
    $allskpd->each(function($item, $key) use ($indikator, &$result, $tahun) {
      $where = $indikator->whereIn('id_skpd',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_peserta'] = $where->sum('total');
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

  // indikator aset
  public function getIndikatorAsetPerBulan($kode_skpd = '', $tahun) {
    $allskpd = $this->getSkpdActive($kode_skpd);
    $indikator = $this->getIndikator($kode_skpd, $tahun, 'aset');

    $result = [];
    $allskpd->each(function ($item, $key) use ($indikator, &$result) {
      $where = $indikator->whereIn('id_skpd',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_peserta'] = $where->sum('total');
      $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);

      $semesters = $this->getSemester();
      $semesters->each(function($sem) use ($where, &$result, $key) {
        $result[$key][$sem] = $where->sum($sem);
        return $result;
      });
      return $result;
    });

    return collect($result)->values();
  }

  public function getIndikatorNilaiAsetPerBulan($kode_skpd = '', $tahun) {
    $allskpd = $this->getSkpdActive($kode_skpd);
    $indikator = $this->getNilaiIndikator($kode_skpd, $tahun, 'aset');

    $result = [];
    $allskpd->each(function ($item, $key) use ($indikator, &$result) {
      $where = $indikator->whereIn('id_skpd',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_peserta'] = $where->sum('total');
      $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);

      $semesters = $this->getSemester();
      $semesters->each(function($sem) use ($where, &$result, $key) {
        $result[$key][$sem] = $where->sum($sem);
        return $result;
      });
      return $result;
    });

    return collect($result)->values();
  }

  // indikator tenaga kerja
  public function getIndikatorTKPerBulan($kode_skpd = '', $tahun) {
    $allskpd = $this->getSkpdActive($kode_skpd);
    $indikator = $this->getIndikator($kode_skpd, $tahun, 'tenaga_kerja');

    $result = [];
    $allskpd->each(function ($item, $key) use ($indikator, &$result) {
      $where = $indikator->whereIn('id_skpd',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_peserta'] = $where->sum('total');
      $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);

      $semesters = $this->getSemester();
      $semesters->each(function ($sem) use ($where, &$result, $key) {
        $result[$key][$sem] = $where->sum($sem);
        return $result;
      });
      return $result;
    });

    return collect($result)->values();
  }

  public function getIndikatorNilaiTkPerBulan($kode_skpd = '', $tahun) {
    $allskpd = $this->getSkpdActive($kode_skpd);
    $indikator = $this->getNilaiIndikator($kode_skpd, $tahun, 'tenaga_kerja');

    $result = [];
    $allskpd->each(function ($item, $key) use ($indikator, &$result) {
      $where = $indikator->whereIn('id_skpd',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];
      $result[$key]['kode_skpd'] = $kode_skpd;
      $result[$key]['skpd'] = $item['skpd'];
      $result[$key]['total_peserta'] = $where->sum('total');
      $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);

      $semesters = $this->getSemester();
      $semesters->each(function ($sem) use ($where, &$result, $key) {
        $result[$key][$sem] = $where->sum($sem);
        return $result;
      });
      return $result;
    });

    return collect($result)->values();
  }

  public function getSemester()
  {
    $semesters = collect([
      'semester1'=>'semester1',
      'semester2'=>'semester2'
    ]);

    return $semesters;
  }

  public function getAditionalCountQuery($jenis_indikator, $tahun) {
    if ($jenis_indikator == 'omset') {
      $months = collect(array_reduce(range(1, 12), function ($res, $m) use ($tahun) {
        $month = str_pad($m, 2, "0", STR_PAD_LEFT);
        $res[$month] = \DB::raw("count(distinct (case when to_char(peserta_indikators.tanggal_input, 'yyyymm') =" . $tahun.$month . " then profil_peserta.id else NULL end)) as " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
        return $res;
      }));
      $extend = implode(', ', $months->toArray());
    } else {
      $semesters = collect(['semester1', 'semester2']);

      $res = [];
      $semester = $semesters->map(function ($item) use (&$res, $jenis_indikator) {
        // $res = clean_and_trim($this->getSubQueryAsetTK($jenis_indikator, $item));
        $res = \DB::raw("count(distinct (case when peserta_indikators.jenis_input = '" . $item . "' then profil_peserta.id else NULL end)) as " . $item . "");
        return $res;
      });
      $extend = implode(', ', $semester->toArray());
    }

    return $extend;
  }

  // Aditional Count Query START
  public function getAditionalCountQueryEorder($jenis_indikator, $tahun) {
    if ($jenis_indikator == 'omset') {
      $months = collect(array_reduce(range(1, 12), function ($res, $m) use ($tahun) {
        $month = str_pad($m, 2, "0", STR_PAD_LEFT);
         $res[$month] = \DB::raw("NVL(count(CASE WHEN to_char(to_date(V_TRANSACTION_REPORT.tanggal_pesan,'YYYY-MM-DD HH24:MI:SS'), 'mm') = " . $month . " THEN V_TRANSACTION_REPORT.total_harga END), 0) AS " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
        return $res;
      }));
      $extend = implode(', ', $months->toArray());
    } else {
      $semesters = collect(['semester1', 'semester2']);

      $res = [];
      $semester = $semesters->map(function ($item) use (&$res, $jenis_indikator) {
        // $res = clean_and_trim($this->getSubQueryAsetTK($jenis_indikator, $item));
        $res = \DB::raw("count(distinct (case when peserta_indikators.jenis_input = '" . $item . "' then profil_peserta.id else NULL end)) as " . $item . "");
        return $res;
      });
      $extend = implode(', ', $semester->toArray());
    }

    return $extend;

  }
  // Aditional Count Query END

  public function pivotSkpdIndikator($kode_skpd = '', $tahun = '', $jenis_indikator = 'omset') {
    $subQuery = $this->getAditionalCountQuery($jenis_indikator, $tahun);

    $peserta_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
        'ref_skpd.id as id_skpd',
        \DB::raw("count(distinct profil_peserta.id) as total"),
        \DB::raw($subQuery),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->leftJoin('peserta_indikators', function ($skpd) use ($jenis_indikator, $tahun) {
        $skpd->on('peserta_indikators.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
          ->where('peserta_indikators.jenis_indikator', $jenis_indikator)
          ->where(\DB::raw("TO_CHAR(TO_DATE(peserta_indikators.tanggal_input),'yyyy')"), $tahun)
          ->where('peserta_indikators.is_validated', 1);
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
      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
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
      'ref_skpd.id'
    ])
    ->get();

    $result = $peserta_skpd->map(function ($peserta) use ($jenis_indikator){
      $return = [
        'id_skpd' => (int) $peserta->id_skpd,
        'total' => (int) $peserta->total,
      ];
      $exts = collect([]);
      if($jenis_indikator == 'omset') {
        $exts = collect(array_reduce(range(1, 12), function ($res, $m) use ($peserta) {
          $month = str_pad($m, 2, "0", STR_PAD_LEFT);
          $monthText = strtolower(strftime("%B", mktime(0, 0, 0, $month, 10)));
          $res[$monthText] = (int) $peserta->{$monthText};
          return $res;
        }));
      }
      else {
        $exts = collect([
          'semester1' => (int) $peserta->semester1,
          'semester2' => (int) $peserta->semester2,
        ]);
      }

      return array_merge($return, $exts->toArray());
    });
    return $result;
  }

  // SKPD Indikator EORDER START
  public function pivotSkpdIndikatorEorder($kode_skpd = '', $tahun = '', $jenis_indikator = 'omset') {
    $subQuery = $this->getAditionalCountQueryEorder($jenis_indikator, $tahun);

    $peserta_skpd = \DB::connection(config('database.replica'))->table('V_TRANSACTION_REPORT')
    ->select([
        'ref_skpd.id as id_skpd',
        \DB::raw("count( profil_peserta.id) as total"),
        \DB::raw($subQuery),
      ])
      ->join('V_REGISTERED_UMKM_REPORT', 'V_REGISTERED_UMKM_REPORT.ID_UMKM', 'V_TRANSACTION_REPORT.ID_UMKM')
      ->join('profil_peserta', 'profil_peserta.nik', 'v_registered_umkm_report.nik_umkm')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ;

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
    }

    if ($tahun != 'all') {
      $peserta_skpd = $peserta_skpd->where(\DB::raw("TO_CHAR(TO_DATE(V_TRANSACTION_REPORT.tanggal_pesan,'YYYY-MM-DD HH24:MI:SS'),'yyyy')"), $tahun);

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
      'ref_skpd.id'
    ])
    ->get();

    $result = $peserta_skpd->map(function ($peserta) use ($jenis_indikator){
      $return = [
        'id_skpd' => (int) $peserta->id_skpd,
        'total' => (int) $peserta->total,
      ];
      $exts = collect([]);
      if($jenis_indikator == 'omset') {
        $exts = collect(array_reduce(range(1, 12), function ($res, $m) use ($peserta) {
          $month = str_pad($m, 2, "0", STR_PAD_LEFT);
          $monthText = strtolower(strftime("%B", mktime(0, 0, 0, $month, 10)));
          $res[$monthText] = (int) $peserta->{$monthText};
          return $res;
        }));
      }
      else {
        $exts = collect([
          'semester1' => (int) $peserta->semester1,
          'semester2' => (int) $peserta->semester2,
        ]);
      }

      return array_merge($return, $exts->toArray());
    });
    return $result;

  }
  // SKPD Indikator END

  public function pivotSkpdNilaiIndikator($kode_skpd = '', $tahun = '', $jenis_indikator = 'omset') {
    $subQuery = $this->getAditionalQuery($jenis_indikator, $tahun);

    $peserta_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
        'ref_skpd.id as id_skpd',
        \DB::raw("count(distinct profil_peserta.id) as total"),
        \DB::raw($subQuery),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->leftJoin('peserta_indikators', function ($skpd) use ($jenis_indikator, $tahun) {
        $skpd->on('peserta_indikators.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
          ->where('peserta_indikators.jenis_indikator', $jenis_indikator)
          ->where(\DB::raw("TO_CHAR(TO_DATE(peserta_indikators.tanggal_input),'yyyy')"), $tahun)
          ->where('peserta_indikators.is_validated', 1);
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
      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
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
      'ref_skpd.id'
    ])
    ->get();

    $result = $peserta_skpd->map(function ($peserta) use ($jenis_indikator){
      $return = [
        'id_skpd' => (int) $peserta->id_skpd,
        'total' => (int) $peserta->total,
      ];
      $exts = collect([]);
      if($jenis_indikator == 'omset') {
        $exts = collect(array_reduce(range(1, 12), function ($res, $m) use ($peserta) {
          $month = str_pad($m, 2, "0", STR_PAD_LEFT);
          $monthText = strtolower(strftime("%B", mktime(0, 0, 0, $month, 10)));
          $res[$monthText] = (int) $peserta->{$monthText};
          return $res;
        }));
      }
      else {
        $exts = collect([
          'semester1' => (int) $peserta->semester1,
          'semester2' => (int) $peserta->semester2,
        ]);
      }

      return array_merge($return, $exts->toArray());
    });
    return $result;
  }

    // Get SUB Query Month Eorder Start
    // public function getAditionalQueryEorderTotal($jenis_indikator) {
    //     // $months = collect(array_reduce(range(1, 12), function ($res, $m) {
    //     //   $month = str_pad($m, 2, "0", STR_PAD_LEFT);
    //     //   $res[$month] = \DB::raw("NVL(sum(CASE WHEN to_char(to_date(V_TRANSACTION_REPORT.tanggal_pesan,'YYYY-MM-DD HH24:MI:SS'), 'mm') = " . $month . " THEN V_TRANSACTION_REPORT.total_harga END), 0) AS " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
    //     //   return $res;
    //     // }));
    //     // $extend = implode(', ', $months->toArray());
    //     $peserta_skpd = \DB::connection(config('database.replica'))->table('V_TRANSACTION_REPORT')
    //     ->select([
    //       \DB::raw("count(distinct profil_peserta.id) as total"),
    //     ])
    //     ->join('V_REGISTERED_UMKM_REPORT', 'V_REGISTERED_UMKM_REPORT.ID_UMKM', 'V_TRANSACTION_REPORT.ID_UMKM')
    //     ->join('profil_peserta', 'profil_peserta.nik', 'V_REGISTERED_UMKM_REPORT.NIK_UMKM')
    //     ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', 'profil_peserta.id')
    //     ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    //     ->join('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id');

    //     if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
    //       $skpd_ids = $this->mappingSkpd($kode_skpd);
    //       $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
    //     }

    //     if (auth()->user()->isKasatpel()) {
    //       $kasatpel_id = optional(auth()->user()->profil)->id;
    //       $peserta_skpd = $peserta_skpd->leftJoin('profil_pendamping', 'profil_pendamping.id', 'peserta_kelompok_sasaran.pendamping_id')->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    //     }

    //     if (auth()->user()->isPendamping()) {
    //       $pendamping_id = optional(auth()->user()->profil)->id;
    //       $peserta_skpd = $peserta_skpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    //     }

    //     $peserta_skpd = $peserta_skpd
    //     ->get();

    //   return $peserta_skpd;
    // }
    // Get SUB Query Month Eorder End

  // pivot Skpd Nilai Indikator Eorder START
  public function pivotSkpdNilaiIndikatorEorder($kode_skpd = '', $tahun = '', $jenis_indikator = 'omset') {
    $subQuery = $this->getAditionalQueryEorder($jenis_indikator, $tahun);

    // $subQueryTotal = $this->getAditionalQueryEorderTotal($jenis_indikator, $tahun);
    $peserta_skpd = \DB::connection(config('database.replica'))->table('V_TRANSACTION_REPORT')
    ->select([
        'ref_skpd.id as id_skpd',
        \DB::raw("sum(V_TRANSACTION_REPORT.TOTAL_HARGA) as total"),
        \DB::raw($subQuery),
        // \DB::raw($subQueryTotal),
      ])
      ->join('V_REGISTERED_UMKM_REPORT', 'V_REGISTERED_UMKM_REPORT.ID_UMKM', 'V_TRANSACTION_REPORT.ID_UMKM')
      ->join('profil_peserta', 'profil_peserta.nik', 'V_REGISTERED_UMKM_REPORT.NIK_UMKM')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id')
      ;


    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
    }

    if ($tahun != 'all') {
      $peserta_skpd = $peserta_skpd->where(\DB::raw("TO_CHAR(TO_DATE(V_TRANSACTION_REPORT.tanggal_pesan,'YYYY-MM-DD HH24:MI:SS'),'yyyy')"), $tahun);
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_skpd = $peserta_skpd->leftJoin('profil_pendamping', 'profil_pendamping.id', 'peserta_kelompok_sasaran.pendamping_id')->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_skpd = $peserta_skpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $peserta_skpd = $peserta_skpd
    ->groupBy([
      'ref_skpd.id'
    ])
    ->get();

    $result = $peserta_skpd->map(function ($peserta) use ($jenis_indikator){
      $return = [
        'id_skpd' => (int) $peserta->id_skpd,
        'total' => (int) $peserta->total,
      ];
      $exts = collect([]);
      if($jenis_indikator == 'omset') {
        $exts = collect(array_reduce(range(1, 12), function ($res, $m) use ($peserta) {
          $month = str_pad($m, 2, "0", STR_PAD_LEFT);
          $monthText = strtolower(strftime("%B", mktime(0, 0, 0, $month, 10)));
          $res[$monthText] = (int) $peserta->{$monthText};
          return $res;
        }));
      }
      else {
        $exts = collect([
          'semester1' => (int) $peserta->semester1,
          'semester2' => (int) $peserta->semester2,
        ]);
      }

      return array_merge($return, $exts->toArray());
    });
    return $result;
  }
  // pivot Skpd Nilai Indikator Eorder END


  public function getSubQueryAsetTK($indikator, $typeInput) {
    $query = \DB::raw("max (
      case
			when
        peserta_indikators.jenis_indikator = '".$indikator."'
			 then
				(
				select
					nilai
				from
					peserta_indikators pi
				where
					pi.peserta_id = peserta_indikators.peserta_id
					and to_char( pi.tanggal_input, 'yyyy' ) = to_char( peserta_indikators.tanggal_input, 'yyyy' )
					and tanggal_input = (
					select
						max( pi_tgl.tanggal_input )
					from
						peserta_indikators pi_tgl
					where
						pi_tgl.peserta_id = pi.peserta_id
						and pi_tgl.jenis_indikator = pi.jenis_indikator
						and pi_tgl.is_validated = 1
            and pi_tgl.jenis_input = '" . $typeInput . "'
						and to_char( pi_tgl.tanggal_input, 'yyyy' ) = to_char( peserta_indikators.tanggal_input, 'yyyy' )
					)
					and jenis_input = (
					select
						max( pi_jns.jenis_input )
					from
						peserta_indikators pi_jns
					where
						pi_jns.peserta_id = pi.peserta_id
						and pi_jns.jenis_indikator = pi.jenis_indikator
            and pi_jns.jenis_input = '".$typeInput."'
						and to_char( pi_jns.tanggal_input, 'yyyy' ) = to_char( pi.tanggal_input, 'yyyy' )
						and pi_jns.is_validated = 1
					)
					and pi.jenis_indikator = '".$indikator."'
					and rownum = 1
				) else null
			end) as ".$typeInput."");
      return $query;
  }

  public function getAditionalQuery($jenis_indikator) {
    if ($jenis_indikator == 'omset') {
      $months = collect(array_reduce(range(1, 12), function ($res, $m) {
        $month = str_pad($m, 2, "0", STR_PAD_LEFT);
        $res[$month] = \DB::raw("sum(case when peserta_indikators.jenis_indikator = 'omset' and to_char(to_date(peserta_indikators.tanggal_input ), 'mm') =" . $month . " then peserta_indikators.nilai else 0 end) as " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
        return $res;
      }));
      $extend = implode(', ', $months->toArray());
    } else {
      $semesters = collect(['semester1', 'semester2']);

      $res = [];
      $semester = $semesters->map(function ($item) use (&$res, $jenis_indikator) {
        $res = clean_and_trim($this->getSubQueryAsetTK($jenis_indikator, $item));
        return $res;
      });
      $extend = implode(', ', $semester->toArray());
    }

    return $extend;
  }

  // Get SUB Query Month Eorder Start
  public function getAditionalQueryEorder($jenis_indikator) {
    if ($jenis_indikator == 'omset') {
      $months = collect(array_reduce(range(1, 12), function ($res, $m) {
        $month = str_pad($m, 2, "0", STR_PAD_LEFT);
        $res[$month] = \DB::raw("NVL(sum(CASE WHEN to_char(to_date(V_TRANSACTION_REPORT.tanggal_pesan,'YYYY-MM-DD HH24:MI:SS'), 'mm') = " . $month . " THEN V_TRANSACTION_REPORT.total_harga END), 0) AS " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
        return $res;
      }));
      $extend = implode(', ', $months->toArray());
    } else {
      $semesters = collect(['semester1', 'semester2']);

      $res = [];
      $semester = $semesters->map(function ($item) use (&$res, $jenis_indikator) {
        $res = clean_and_trim($this->getSubQueryAsetTK($jenis_indikator, $item));
        return $res;
      });
      $extend = implode(', ', $semester->toArray());
    }

    return $extend;
  }
  // Get SUB Query Month Eorder End

  public function exportQuery($tahun, $kode_skpd, $jenis_indikator) {
    $extend = $this->getAditionalQuery($jenis_indikator);
    $peserta_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'ref_skpd.nama as skpd',
      \DB::raw($extend),
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'peserta_kelompok_sasaran.periode',
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->leftJoin('peserta_indikators', function ($skpd) use ($jenis_indikator, $tahun) {
      $skpd->on('peserta_indikators.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->where('peserta_indikators.jenis_indikator', $jenis_indikator)
      ->where(\DB::raw("TO_CHAR(TO_DATE(peserta_indikators.tanggal_input),'yyyy')"), $tahun)
      ->where('peserta_indikators.is_validated', 1);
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
      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
    }
    
  
    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_skpd = $peserta_skpd->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }
  

   if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_skpd = $peserta_skpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $peserta_skpd = $peserta_skpd
    ->groupBy([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'ref_skpd.nama',
      'profil_pendamping.nama',
      'profil_kasatpel.nama',
      'peserta_kelompok_sasaran.periode'
    ])
   ->get();
   
   return $peserta_skpd;
  }

  public function exportIndikator($params) {
  
    $tahun = $params['tahun'];
    $kode_skpd = $params['kode_skpd'];
    $jenis_indikator = $params['type'];
    $indikator = $this->exportQuery($tahun, $kode_skpd, $jenis_indikator);
   // dd($indikator);
    foreach ($indikator as $data) {
      if($jenis_indikator == 'omset') {
      $total = $data->january + $data->february + $data->march + $data->april + $data->may + $data->june
              + $data->july + $data->august + $data->september + $data->october
              + $data->november + $data->december;
        yield collect([
          'Nama Lengkap' => $data->nama,
          'NIK' => $data->nik,
          'SKPD' => $data->skpd,
          'Pendamping' => $data->pendamping,
          'Kasatpel' => $data->kasatpel,
          'Periode' => $data->periode,
          'Januari' => !empty($data->january) ? number_format($data->january) : '-',
          "Februari" => !empty($data->february) ? number_format($data->february) : '-',
          "Maret" => !empty($data->march) ? number_format($data->march) : '-',
          "April" => !empty($data->april) ? number_format($data->april) : '-',
          "Mei" => !empty($data->may) ? number_format($data->may) : '-',
          "Juni" => !empty($data->june) ? number_format($data->june) : '-',
          "Juli" => !empty($data->july) ? number_format($data->july) : '-',
          "Agustus" => !empty($data->august) ? number_format($data->august) : '-',
          "September" => !empty($data->september) ? number_format($data->september) : '-',
          "Oktober" => !empty($data->october) ? number_format($data->october) : '-',
          "November" => !empty($data->november) ? number_format($data->november) : '-',
          "Desember" => !empty($data->december) ? number_format($data->december) : '-',
          "Total" => !empty($total) ? number_format($total) : '-',
        ]);
      }
      else {
        yield collect([
          'Nama Lengkap' => $data->nama,
          'NIK' => $data->nik,
          'SKPD' => $data->skpd,
          'Pendamping' => $data->pendamping,
          'Kasatpel' => $data->kasatpel,
          'Periode' => $data->periode,
          'Semester 1' => $data->semester1,
          "Semester 2" => $data->semester2,
        ]);
      }
    }
  }

  // Export Eorder Start
  public function exportEorderQuery($tahun, $kode_skpd, $jenis_indikator) {
    $extend = $this->getAditionalQueryEorder($jenis_indikator);
    $peserta_skpd = \DB::connection(config('database.replica'))->table('V_TRANSACTION_REPORT')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'V_REGISTERED_UMKM_REPORT.NAMA_UMKM',
      'ref_skpd.nama as skpd',
      \DB::raw($extend),
      'profil_pendamping.nama as pendamping',
      'peserta_kelompok_sasaran.periode',
    ])
    ->join('V_REGISTERED_UMKM_REPORT', 'V_REGISTERED_UMKM_REPORT.ID_UMKM', '=', 'V_TRANSACTION_REPORT.ID_UMKM')
    ->join('PROFIL_PESERTA', 'PROFIL_PESERTA.NIK', '=', 'V_REGISTERED_UMKM_REPORT.NIK_UMKM')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->where('ref_skpd.active', true)
    ->where('ref_kelompok_sasaran.active', 1)
    // ->where(\DB::raw("TO_CHAR(TO_DATE(peserta_indikators.tanggal_input),'yyyy')"), $tahun)
    ->where(\DB::raw("TO_CHAR(TO_DATE(V_TRANSACTION_REPORT.tanggal_pesan,'YYYY-MM-DD HH24:MI:SS'),'yyyy')"), $tahun)
    // ->where('profil_peserta.active', 1)
    // ->where('profil_peserta.is_have_usaha', 1)
    // ->whereNotIn('profil_peserta.id', function ($q) {
    //   $q->select('peserta_id')->from('peserta_pelatihan_antrians');
    // })
    ;

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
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
      'profil_peserta.nik',
      'profil_peserta.nama',
      'ref_skpd.nama',
      'profil_pendamping.nama',
      'V_REGISTERED_UMKM_REPORT.NAMA_UMKM',
      'peserta_kelompok_sasaran.periode'
    ])
    ->get();

    return $peserta_skpd;
  }

// ------------------------------------------------------------------

  public function exportIndikatorEorder($params) {
    $tahun = $params['tahun'];
    $kode_skpd = $params['kode_skpd'];
    $jenis_indikator = $params['type'];
    $indikator = $this->exportEorderQuery($tahun, $kode_skpd, $jenis_indikator);

    foreach ($indikator as $data) {
      if($jenis_indikator == 'omset') {
        yield collect([
          'Nama Lengkap' => $data->nama,
          'NIK' => $data->nik,
          'SKPD' => $data->skpd,
          'Pendamping' => $data->pendamping,
          'Nama UMKM' => $data->nama_umkm,
          'Periode' => $data->periode,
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
      else {
        yield collect([
          'Nama Lengkap' => $data->nama,
          'NIK' => $data->nik,
          'SKPD' => $data->skpd,
          'Pendamping' => $data->pendamping,
          // 'Kasatpel' => $data->kasatpel,
          'Periode' => $data->periode,
          'Semester 1' => $data->semester1,
          "Semester 2" => $data->semester2,
        ]);
      }
    }
  }
  // Export Eorder End
}
