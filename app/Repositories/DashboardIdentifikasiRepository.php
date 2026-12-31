<?php

namespace App\Repositories;

use App\Http\Controllers\Backend\BackendController;


class DashboardIdentifikasiRepository extends BackendController
{

  public function sudahIdentifikasi($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('peserta_identifikasi')
      ->select([
        \DB::raw('COUNT( DISTINCT peserta_identifikasi.peserta_id) as sudah_identifikasi'),
      ])
      // ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_identifikasi.peserta_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_identifikasi.peserta_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query->first();

    return [
      "sudah_identifikasi" => $query,
    ];
  }

  public function belumIdentifikasi($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw('COUNT(profil_peserta.id) as belum_identifikasi'),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

      if (auth()->user()->isPendamping()) {
        $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
      }

      if (auth()->user()->isKasatpel()) {
        $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $profil->id);
      }

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }

      $query = $query
      ->where('ref_kelompok_sasaran.active', 1)
      ->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_identifikasi');
      })->first();

    // if (auth()->user()->isPendamping()) {
    //   $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    // }

    // if (!empty($kode_skpd)) {
    //   $skpd_ids = $this->mappingSkpd($kode_skpd);
    //   if (!auth()->user()->isAdminUmkm()) {
    //     $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    //   }
    // }

    return [
      "belum_identifikasi" => $query,
    ];
  }

  public function pendidikanIdentifikasi($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        'profil_peserta.pendidikan as name',
        \DB::raw('COUNT(DISTINCT profil_peserta.id) as jumlah')
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id')
      // ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      // ->where('ref_kelompok_sasaran.active', 1)
      ->groupBy('profil_peserta.pendidikan')
      ->orderBy('jumlah')->get();

    $pnddkn = collect([
      ['name' => 'Tamat SD/Sederajat', 'alias' => 'SD/Sederajat', 'urutan' => 1],
      ['name' => 'SLTP/Sederajat', 'alias' => 'SLTP/Sederajat', 'urutan' => 2],
      ['name' => 'SLTA/Sederajat', 'alias' => 'SLTA/Sederajat', 'urutan' => 3],
      ['name' => 'Diploma I/II', 'alias' => 'Diploma I/II', 'urutan' => 4],
      ['name' => 'Akademi/Diploma III/Sarjana Muda', 'alias' => 'Diploma III', 'urutan' => 5],
      ['name' => 'Diploma IV/Strata I', 'alias' => 'Strata I', 'urutan' => 6],
      ['name' => 'Strata-II', 'alias' => 'Strata II', 'urutan' => 7],
      ['name' => 'Strata-III', 'alias' => 'Strata III', 'urutan' => 8],
      ['name' => 'Belum Tamat SD/Sederajat', 'alias' => 'Belum Tamat SD', 'urutan' => 9],
      ['name' => 'Tidak/Blm Sekolah', 'alias' => 'Tidak Sekolah', 'urutan' => 10],
    ]);

    $result = $query->map(function ($data) use ($pnddkn) {
      $res = $res = $pnddkn->firstWhere('name', $data->name);

      return [
        'name' => $res['alias'],
        'order' => $res['urutan'],
        'jumlah' => (int) $data->jumlah
      ];
    });

    return $result->sortBy('order')->values();
  }

  public function tahunBergabungPeserta($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw('COUNT(DISTINCT profil_peserta.id) as jumlah'),
      'peserta_kelompok_sasaran.periode'
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy('peserta_kelompok_sasaran.periode')
      ->orderBy('jumlah')->get();

    return $query;
  }

  public function getjenisUsaha($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'ref_jenis_usaha.nama as jenis_usaha',
      'ref_jenis_usaha.id as id',
      \DB::raw('count(DISTINCT peserta_profil_usaha.id ) AS jumlah')
    )
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_identifikasi', 'peserta_identifikasi.profil_usaha_id', '=', 'peserta_profil_usaha.id')
    ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_profil_usaha.jenis_usaha');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(['ref_jenis_usaha.nama', 'ref_jenis_usaha.id'])
      ->orderByDesc('jumlah')
      ->get();

    $output = $query->map(function ($data) {
      return [
        'jenis_usaha' => $data->jenis_usaha,
        'id' => $data->id,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  public function gethaveUsaha($kode_skpd = '')
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }
    $profil = auth()->user()->profil;

    $punya_usaha = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      \DB::raw("CASE WHEN peserta_identifikasi.profil_usaha_id is not null THEN 'Punya Usaha' END as status"),
      \DB::raw('COUNT(DISTINCT peserta_identifikasi.peserta_id) as jumlah'),
    ])
    // ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if ($skpd_id && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $punya_usaha = $punya_usaha->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $punya_usaha = $punya_usaha->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (auth()->user()->isPendamping()) {
      $punya_usaha = $punya_usaha->where("peserta_identifikasi.pendamping_id", $profil->id);
    }

    $punya_usaha = $punya_usaha
            ->whereNotNull('profil_usaha_id')
            ->groupBy(\DB::raw("CASE WHEN peserta_identifikasi.profil_usaha_id is not null THEN 'Punya Usaha' END"))
            ->get();

    $tidak_punya_usaha = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      \DB::raw("CASE WHEN peserta_identifikasi.profil_usaha_id is null THEN 'Tidak Punya Usaha' END as status"),
      \DB::raw('COUNT(DISTINCT peserta_identifikasi.peserta_id) as jumlah'),
    ])
    // ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if ($skpd_id && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $tidak_punya_usaha = $tidak_punya_usaha->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()->isPendamping()) {
      $tidak_punya_usaha = $tidak_punya_usaha->where("peserta_identifikasi.pendamping_id", $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $tidak_punya_usaha = $tidak_punya_usaha->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $tidak_punya_usaha = $tidak_punya_usaha
            ->whereNull('profil_usaha_id')
            ->groupBy(\DB::raw("CASE WHEN peserta_identifikasi.profil_usaha_id is null THEN 'Tidak Punya Usaha' END"))
            ->get();

    $query = $punya_usaha->merge($tidak_punya_usaha);
    $output = $query->map(function ($data) {
      return [
        'status' => $data->status,
        'jumlah' => $data->jumlah,
      ];
    });
    return $output;
  }

  // omset
  public function getStatistikOmset($tahun, $id)
  {
    $jenis_input = 'omset';
    $years = collect(explode(',', $tahun));

    $query = \DB::connection(config('database.replica'))->table('peserta_indikators');
    $query = $query->select(
      config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT( tanggal_input, '%m' ) bulan") : \DB::raw("TO_CHAR( tanggal_input, 'MM' ) bulan"),
      config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
      'peserta_indikators.is_validated',
      'peserta_indikators.nilai as nilai'
      )
      ->join('peserta_identifikasi', 'peserta_identifikasi.pendamping_id', '=', 'peserta_indikators.peserta_id');

      if (auth()->user()->isPendamping()) {
        $query = $query->where('peserta_identifikasi.pendamping_id', $id);
      }

      if (auth()->user()->isKasatpel()) {
        $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $id);
      }

      $query = $query->where('is_validated', 1)
      ->where('peserta_indikators.jenis_indikator', $jenis_input)
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'where' : 'orWhere';
          $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
        }
      })
      ->get();

    $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
      return $res;
    }));

    $result = $years->map(function ($year) use ($query, $bulan) {
      $months = $query->where('tahun', $year);

      $output = $bulan->map(function ($month, $key) use ($year, $months) {
        $total = $months->where('bulan', $key)->sum('nilai');
        return [
          'bulan' => $month,
          'tahun' => $year,
          'jumlah' => $total
        ];
      });

      return $output->values();
    });

    return $result;
  }

    // omset Eorder
    public function getStatistikOmsetEorder($tahun, $id)
    {
      $jenis_input = 'omset';
      $years = collect(explode(',', $tahun));
  
      $query = \DB::connection(config('database.replica'))->table('peserta_indikators');
      $query = $query->select(
        config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT( tanggal_input, '%m' ) bulan") : \DB::raw("TO_CHAR( tanggal_input, 'MM' ) bulan"),
        config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
        'peserta_indikators.is_validated',
        'peserta_indikators.nilai as nilai'
        )
        ->join('peserta_identifikasi', 'peserta_identifikasi.pendamping_id', '=', 'peserta_indikators.peserta_id');
  
        if (auth()->user()->isPendamping()) {
          $query = $query->where('peserta_identifikasi.pendamping_id', $id);
        }
  
        if (auth()->user()->isKasatpel()) {
          $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
          ->where('profil_pendamping.kasatpel_id', $id);
        }
  
        $query = $query->where('is_validated', 1)
        ->where('peserta_indikators.jenis_indikator', $jenis_input)
        ->where(function ($q) use ($years) {
          foreach ($years as $key => $value) {
            $where = $key == 0 ? 'where' : 'orWhere';
            $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
          }
        })
        ->get();
  
      $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
        $month = str_pad($m, 2, "0", STR_PAD_LEFT);
        $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
        return $res;
      }));
  
      $result = $years->map(function ($year) use ($query, $bulan) {
        $months = $query->where('tahun', $year);
  
        $output = $bulan->map(function ($month, $key) use ($year, $months) {
          $total = $months->where('bulan', $key)->sum('nilai');
          return [
            'bulan' => $month,
            'tahun' => $year,
            'jumlah' => $total
          ];
        });
  
        return $output->values();
      });
  
      return $result;
    }

  // aset
  public function getStatistikAset($tahun, $id)
  {
    $jenis_input = 'aset';
    $years = collect(explode(',', $tahun));

    $query = \DB::connection(config('database.replica'))->table('peserta_indikators');
    $query = $query->select(
      config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
      'peserta_indikators.nilai as nilai',
      'peserta_indikators.jenis_input as jenis_input'
    )
      ->join('peserta_identifikasi', 'peserta_identifikasi.pendamping_id', '=', 'peserta_indikators.peserta_id');

      if (auth()->user()->isPendamping()) {
        $query = $query->where('peserta_identifikasi.pendamping_id', $id);
      }

      if (auth()->user()->isKasatpel()) {
        $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $id);
      }

      $query = $query->where('is_validated', 1)
      ->where('peserta_indikators.jenis_indikator', $jenis_input)
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'where' : 'orWhere';
          $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
        }
      })
      ->get();

    $periodes = collect(['semester1' => 'Semester 1', 'semester2' => 'Semester 2']);

    $result = $years->map(function ($year) use ($query, $periodes) {
      $tahun = $query->where('tahun', $year);

      $output = $periodes->map(function ($periode, $key) use ($year, $tahun) {
        $jumlah = $tahun->where('jenis_input', $key)->sum('nilai');

        $period = explode(' ', $periode);
        $period = implode("\n ", $period);

        return [
          'periode' => $period,
          'tahun' => $year,
          'jumlah' => $jumlah
        ];
      });

      return $output->values();
    });

    return $result->sortBy('tahun')->values();
  }

  // tenaga kerja
  public function getStatistikTenagaKerja($tahun, $id)
  {
    $jenis_input = 'tenaga_kerja';
    $years = collect(explode(',', $tahun));

    $query = new PesertaIndikator;
    $query->setConnection(config('database.replica'));
    $query = $query->select(
      config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
      'peserta_indikators.nilai as nilai',
      'peserta_indikators.jenis_input as jenis_input'
    )
      ->join('peserta_identifikasi', 'peserta_identifikasi.pendamping_id', '=', 'peserta_indikators.peserta_id');

      if (auth()->user()->isPendamping()) {
        $query = $query->where('peserta_identifikasi.pendamping_id', $id);
      }

      if (auth()->user()->isKasatpel()) {
        $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $id);
      }

      $query = $query->where('is_validated', 1)
      ->where('peserta_indikators.jenis_indikator', $jenis_input)
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'where' : 'orWhere';
          $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
        }
      })
      ->get();

    $periodes = collect(['semester1' => 'Semester 1', 'semester2' => 'Semester 2']);

    $result = $years->map(function ($year) use ($query, $periodes) {
      $tahun = $query->where('tahun', $year);

      $output = $periodes->map(function ($periode, $key) use ($year, $tahun) {
        $jumlah = $tahun->where('jenis_input', $key)->sum('nilai');

        $period = explode(' ', $periode);
        $period = implode("\n ", $period);

        return [
          'periode' => $period,
          'tahun' => $year,
          'jumlah' => $jumlah
        ];
      });

      return $output->values();
    });

    return $result->sortBy('tahun')->values();
  }

  // ================================== PANGSA PASAR ======================================
  // by Jk
  public function getPsJenisKelamin($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'peserta_identifikasi.jk_pangsa_pasar as jk',
      \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id ) AS jumlah')
    )
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(['peserta_identifikasi.jk_pangsa_pasar'])
      ->orderByDesc('jumlah')
      ->get();

    $output = $query->map(function ($data) {
      if ($data->jk == "pria") {
        $jk = "Pria";
      } else if ($data->jk == "wanita") {
        $jk = "Wanita";
      } else if ($data->jk == "semua") {
        $jk = "Semua";
      }
      return [
        'jenis_kelamin' => $jk,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  // by usia
  public function getPsUsia($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'peserta_identifikasi.usia_pangsa_pasar as usia',
      \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id ) AS jumlah')
    )
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(['peserta_identifikasi.usia_pangsa_pasar'])
      ->orderByDesc('jumlah')
      ->get();

    $output = $query->map(function ($data) {
      if ($data->usia == "semua_usia") {
        $usia = "Semua Usia";
      } else if ($data->usia == "dewasa") {
        $usia = "Dewasa";
      } else if ($data->usia == "anak_anak") {
        $usia = "Anak - Anak";
      }
      return [
        'usia' => $usia,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  // by ekonomi
  public function getPsEkomoni($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'peserta_identifikasi.ekomoni_pangsa_pasar as ekonomi',
      \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id ) AS jumlah')
    )
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(['peserta_identifikasi.ekomoni_pangsa_pasar'])
      ->orderByDesc('jumlah')
      ->get();

    $output = $query->map(function ($data) {
      if ($data->ekonomi == "semua_kalangan") {
        $ekonomi = "Semua Kalangan";
      } else if ($data->ekonomi == "menengah_keatas") {
        $ekonomi = "Menengah Keatas";
      } else if ($data->ekonomi == "menengah_kebawah") {
        $ekonomi = "Menengah Kebawah";
      }
      return [
        'ekonomi' => $ekonomi,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  // by pelaporan keuangan
  public function getPelaporanKeuangan($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'peserta_identifikasi.laporan_keuangan as status',
      \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id ) AS jumlah')
    )
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(['peserta_identifikasi.laporan_keuangan'])
      ->orderByDesc('jumlah')
      ->get();

    $output = $query->map(function ($data) {
      if ($data->status == "belum") {
        $status = "Belum";
      } else if ($data->status == "sudah") {
        $status = "Sudah";
      }
      return [
        'status' => $status,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  // by akun e-order
  public function getEorder($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'peserta_identifikasi.regist_eorder as status',
      \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id ) AS jumlah')
    )
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(['peserta_identifikasi.regist_eorder'])
      ->orderByDesc('jumlah')
      ->get();

    $output = $query->map(function ($data) {
      if ($data->status == "belum") {
        $status = "Belum";
      } else if ($data->status == "sudah") {
        $status = "Sudah";
      }
      return [
        'status' => $status,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  // by kios bumd
  public function getKiosBumd($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'peserta_identifikasi.join_kios as status',
      \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id ) AS jumlah')
    )
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(['peserta_identifikasi.join_kios'])
      ->orderByDesc('jumlah')
      ->get();

    $output = $query->map(function ($data) {
      if ($data->status == "belum") {
        $status = "Belum";
      } else if ($data->status == "sudah") {
        $status = "Sudah";
      }
      return [
        'status' => $status,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  // by SaranaPrasarana
  public function getSaranaPrasarana($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'peserta_identifikasi.fasilitas as status',
      \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id ) AS jumlah')
    )
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(['peserta_identifikasi.fasilitas'])
      ->orderByDesc('jumlah')
      ->get();

    $output = $query->map(function ($data) {
      if ($data->status == "belum") {
        $status = "Belum";
      } else if ($data->status == "sudah") {
        $status = "Sudah";
      }
      return [
        'status' => $status,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  // by pemodalan
  public function getPemodalan($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'peserta_identifikasi.pemodalan as status',
      \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id ) AS jumlah')
    )
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(['peserta_identifikasi.pemodalan'])
      ->orderByDesc('jumlah')
      ->get();

    $output = $query->map(function ($data) {
      if ($data->status == "belum") {
        $status = "Belum";
      } else if ($data->status == "sudah") {
        $status = "Sudah";
      }
      return [
        'status' => $status,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  public function psPeralatanUsaha($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('peserta_identifikasi')
    ->select([
      \DB::raw("(CASE WHEN REGEXP_LIKE ( peserta_identifikasi.peralatan_usaha, '[^0-9]+' ) THEN 'Lainnya' else peserta_identifikasi.peralatan_usaha END) AS name"),
      \DB::raw('COUNT(DISTINCT peserta_identifikasi.peserta_id) as jumlah')

    ])
    ->join('profil_peserta', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy(\DB::raw("(CASE WHEN REGEXP_LIKE ( peserta_identifikasi.peralatan_usaha, '[^0-9]+' ) THEN 'Lainnya' else peserta_identifikasi.peralatan_usaha END)"))
      ->orderBy('jumlah')->get();

    $pnddkn = collect([
      ['name' => 1, 'alias' => 'Pendingin makanan/Minuman', 'urutan' => 1],
      ['name' => 2, 'alias' => 'Mesin Press Makanan/Minuman', 'urutan' => 2],
      ['name' => 3, 'alias' => 'Pemanas Makanan/Minuman', 'urutan' => 3],
      ['name' => 4, 'alias' => 'Mesin Jahit', 'urutan' => 4],
      ['name' => 5, 'alias' => 'Tool Kit Service Elektronik', 'urutan' => 5],
      ['name' => 6, 'alias' => 'Mesin Hitung (kasir)', 'urutan' => 6],
      ['name' => 'Lainnya', 'alias' => 'Lainnya', 'urutan' => 7],
    ]);

    $result = $query->map(function ($data) use ($pnddkn) {
      $res = $res = $pnddkn->firstWhere('name', $data->name);

      return [
        'name' => $res['alias'],
        'order' => $res['urutan'],
        'jumlah' => (int) $data->jumlah
      ];
    });

    return $result->sortBy('order')->values();
  }

  // ======================================= END ==========================================

  public function seriesSkpdPeserta($kode_skpd = null)
  {
    $query = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('ref_skpd.kode as sid'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw("'Sudah Identifikasi' as status"),
        \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id) as jumlah'),
      ])
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      } else {
        $query = $query->where('ref_skpd.is_skpd', true);
      }
    } else {
      $query = $query->where('ref_skpd.is_skpd', true);
    }

    if (auth()->user()) {
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_identifikasi.pendamping_id", $pendamping_id);
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $kasatpel_id);
      }
    }

    $query = $query
      ->where('profil_peserta.active', true)
      ->where('ref_skpd.active', true)
      ->groupBy([
        'ref_skpd.kode',
        'ref_skpd.nama',
      ])
      ->orderBy('ref_skpd.kode', 'asc')
      ->orderBy('jumlah', 'asc')
      ->get();

    // $belumIdentifikasi = $this->belumIdentifikasiSKPD($kode_skpd);
    // $query = $query->merge($belumIdentifikasi);

    if (auth()->user()->isAdminUmkm() || auth()->user()->is_super_admin) {
      $data_ukpd = $this->seriesUkpdPeserta($kode_skpd);
      $query = $query->merge($data_ukpd);
    }

    return $query;
  }

  // public function belumIdentifikasiSKPD($kode_skpd = null)
  // {
  //   $query = \DB::connection(config('database.replica'))->table('profil_peserta')
  //   ->select([
  //     \DB::raw('ref_skpd.kode as sid'),
  //     \DB::raw('ref_skpd.nama as skpd'),
  //     \DB::raw("'Belum Identifikasi' as status"),
  //     \DB::raw('count(profil_peserta.id) as jumlah'),
  //   ])
  //   ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
  //   ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
  //   ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

  //   if (!empty($kode_skpd)) {
  //     if (!auth()->user()->isAdminUmkm()) {
  //       $skpd_ids = $this->mappingSkpd($kode_skpd);
  //       $query = $query->whereIn('ref_skpd.id', $skpd_ids);
  //     } else {
  //       $query = $query->where('ref_skpd.is_skpd', true);
  //     }
  //   } else {
  //     $query = $query->where('ref_skpd.is_skpd', true);
  //   }

  //   if (auth()->user()) {
  //     if (auth()->user()->isPendamping()) {
  //       $pendamping_id = optional(auth()->user()->profil)->id;
  //       $query = $query->where("peserta_identifikasi.pendamping_id", $pendamping_id);
  //     }
  //   }

  //   $query = $query
  //     ->where('ref_kelompok_sasaran.active', 1)
  //     ->whereNotIn('profil_peserta.id', function ($q) {
  //       $q->select('peserta_id')->from('peserta_identifikasi');
  //     })
  //     ->where('ref_skpd.active', true)
  //     ->groupBy([
  //       'ref_skpd.kode',
  //       'ref_skpd.nama',
  //     ])
  //     ->orderBy('ref_skpd.kode', 'asc')
  //     ->orderBy('jumlah', 'asc')
  //     ->get();

  //   return $query;
  // }

  public function seriesUkpdPeserta($kode_skpd = null)
  {
    $ukpd = \DB::connection(config('database.replica'))->table('ref_skpd')
      ->select([
        'id',
        'kode',
        'nama',
        'tahun_aktif',
        config('database.default') == 'mysql' ? \DB::raw("CONCAT(LEFT(ref_skpd.kode,5),'000') as kode_induk") : \DB::raw("CONCAT(SUBSTR(ref_skpd.kode,1,5),'000') as kode_induk"),
      ])->where('is_skpd', false);

    //hitung pivot peserta pkt di skpd diambil dari data ukpd
    $query = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('ref_skpd.kode as sid'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw("'Sudah Identifikasi' as status"),
        \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id) as jumlah'),
      ])
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (empty($kode_skpd) || (!empty($kode_skpd) && !is_skpd($kode_skpd)) || auth()->user()->isAdminUmkm()) {
      $query = $query->joinSub($ukpd, 'ukpd', function ($join) {
        $join->on('ukpd.id', '=', 'profil_peserta.skpd_id');
      });
    }

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);

      if (is_skpd($kode_skpd)) {
        $query = $query
          ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
          ->whereIn('ref_skpd.id', $skpd_ids);
      } else {
        $query = $query->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode')
          ->whereIn('ref_skpd.id', $skpd_ids);
      }
    } else {
      $query = $query->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk');
    }

    $query = $query
      ->where('profil_peserta.active', true)
      ->groupBy([
        'ref_skpd.kode',
        'ref_skpd.nama',
      ])
      ->orderBy('jumlah', 'desc')
      ->get();

    return $query;
  }

  public function pivotAddressPeserta($kode_skpd, $jenis, $filter = '')
  {
    $profil = auth()->user()->profil;
    if ($jenis == 'prop') {
      $lokasi = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.ktp_jakarta = 1, profil_peserta.kabupaten, "NON DKI")')
      : \DB::raw("CASE WHEN profil_peserta.ktp_jakarta = 1 THEN profil_peserta.kabupaten ELSE 'NON DKI' END");
      $sub_lokasi = 'kab';
    }
    if ($jenis == 'kab') {
      $lokasi = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.ktp_jakarta = 1, profil_peserta.kecamatan, "NON DKI")')
      : \DB::raw("CASE WHEN profil_peserta.ktp_jakarta = 1 THEN profil_peserta.kecamatan ELSE 'NON DKI' END");
      $sub_lokasi = 'kec';
    }
    if ($jenis == 'kec') {
      $lokasi = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.ktp_jakarta = 1, profil_peserta.kelurahan, "NON DKI")')
      : \DB::raw("CASE WHEN profil_peserta.ktp_jakarta = 1 THEN profil_peserta.kelurahan ELSE 'NON DKI' END");
      $sub_lokasi = 'kel';
    }
    if ($jenis == 'kel') {
      $lokasi = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.ktp_jakarta = 1, profil_peserta.kelurahan, "NON DKI")')
      : \DB::raw("CASE WHEN profil_peserta.ktp_jakarta = 1 THEN profil_peserta.kelurahan ELSE 'NON DKI' END");
      $sub_lokasi = '';
    }

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw("'" . $sub_lokasi . "' as sub_lokasi"),
      \DB::raw($lokasi . " as lokasi"),
      \DB::raw('count(DISTINCT peserta_identifikasi.peserta_id) as jumlah')
    ])
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('ref_provinsi', 'ref_provinsi.id', '=', 'profil_peserta.provinsi')
      ->leftJoin('ref_kabupaten', 'ref_kabupaten.id', '=', 'profil_peserta.kabupaten')
      ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'profil_peserta.kecamatan')
      ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'profil_peserta.kelurahan')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if ($jenis == 'prop') {
      $query = $query
      ->groupBy(\DB::raw($lokasi));
    }
    if ($jenis == 'kab') {
      $query = $query->where('profil_peserta.kabupaten', $filter)
        ->groupBy(\DB::raw($lokasi));
    }
    if ($jenis == 'kec') {
      $query = $query->where('profil_peserta.kecamatan', $filter)
        ->groupBy(\DB::raw($lokasi));
    }
    if ($jenis == 'kel') {
      $query = $query->where('profil_peserta.kelurahan', $filter)
        ->groupBy(\DB::raw($lokasi));
    }

    $query = $query
      ->orderBy('jumlah')
      ->get();

    $result = $query->map(function ($data) {
      return [
        'sub_lokasi' => $data->sub_lokasi,
        'lokasi' => $data->lokasi,
        'jumlah' => (int) $data->jumlah,
      ];
    });

    return $result;
  }
}
