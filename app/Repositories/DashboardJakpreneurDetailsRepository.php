<?php

namespace App\Repositories;

use App\Http\Controllers\Backend\BackendController;

/**
 * Class DashboardJakpreneurDetailsRepository.
 */
class DashboardJakpreneurDetailsRepository extends BackendController
{
  public function detailRealisasi($kode_skpd = '') {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw("TO_CHAR(peserta_kelompok_sasaran.created_at, 'YYYY') as tahun"),
      'profil_peserta.ktp_jakarta',
      \DB::raw('COUNT(DISTINCT profil_peserta.id) as jumlah')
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
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_kelompok_sasaran.created_at, 'YYYY')"),
      'profil_peserta.ktp_jakarta'
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_kelompok_sasaran.created_at, 'YYYY')"))
    ->get();

    $years = $query->map(function($q){
      return (int) $q->tahun;
    })->unique();

    $statuses = $query->map(function($q){
      return (int) $q->ktp_jakarta;
    })->unique();

    $result = $statuses->map(function ($status) use ($query, $years) {
      $res = $query->where('ktp_jakarta', $status);

      $stts = $years->map(function ($item) use ($res, $status){
        $data = $res->firstWhere('tahun', $item);
        // return $data;
        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status_peserta' => $status == 1 ? 'DKI Jakarta' : 'Non DKI',
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];

      });
      return $stts->values();
    });

    return $result->values();
  }

  public function havePendamping($kode_skpd = '') {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("(CASE WHEN PESERTA_KELOMPOK_SASARAN.PENDAMPING_ID IS NOT NULL THEN 1 ELSE 0 END) as status"),
        \DB::raw('COUNT(profil_peserta.id) as jumlah')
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
      ->groupBy(\DB::raw("(CASE WHEN PESERTA_KELOMPOK_SASARAN.PENDAMPING_ID IS NOT NULL THEN 1 ELSE 0 END)"))
      ->orderBy('jumlah')->get();

    $result = $query->map(function ($item) {
      return [
        'status' => $item->status == 1 ? 'Sudah' : 'Belum',
        'jumlah' => (int) $item->jumlah,
      ];
    });

    return $result;
  }

  public function detailRealisasiTiapBulan($kode_skpd = '', $tahun)
  {
    $subQuery = $this->getSubQueryPerMonth('peserta_kelompok_sasaran.created_at', 'profil_peserta.id');
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'ref_skpd.id as skpd_id',
      
      \DB::raw('COUNT(DISTINCT profil_peserta.id) as total'),
      \DB::raw("TO_CHAR(peserta_kelompok_sasaran.created_at, 'YYYY') as tahun"),
      \DB::raw($subQuery),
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
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(peserta_kelompok_sasaran.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
      ->where('ref_kelompok_sasaran.active', 1)
      ->groupBy([
        \DB::raw("TO_CHAR(peserta_kelompok_sasaran.created_at, 'YYYY')"),
        'ref_skpd.id',
      ])
  
      ->get();
    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pesertaAPBD($kode_skpd) {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("TO_CHAR(PESERTA_PELATIHAN.CREATED_AT, 'YYYY') as tahun"),
        'peserta_pelatihan.status as status',
        \DB::raw('COUNT(profil_peserta.id) as jumlah')
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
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
      ->groupBy([
        \DB::raw("TO_CHAR(PESERTA_PELATIHAN.CREATED_AT, 'YYYY')"),
        'peserta_pelatihan.status'
      ])
      ->orderBy('peserta_pelatihan.status', 'desc')->get();
  
    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];
  }

  public function pesertaKolaborasi($kode_skpd) {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("TO_CHAR(PESERTA_PELATIHAN_KOLABORASI.CREATED_AT, 'YYYY') as tahun"),
        'peserta_pelatihan_kolaborasi.status_absensi as status',
        \DB::raw('COUNT(profil_peserta.id) as jumlah')
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.peserta_id', '=', 'profil_peserta.id')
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
      ->groupBy([
        \DB::raw("TO_CHAR(PESERTA_PELATIHAN_KOLABORASI.CREATED_AT, 'YYYY')"),
        'peserta_pelatihan_kolaborasi.status_absensi'
      ])
      ->orderBy('peserta_pelatihan_kolaborasi.status_absensi', 'desc')
    //  dd(getQueries($query));
    ->get();

    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->prepend(2019)->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];
  }


  public function pesertaPelatihanWuib($kode_skpd){
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("TO_CHAR(PESERTA_PELATIHAN_WUIB.CREATED_AT, 'YYYY') as tahun"),
     //   'PESERTA_PELATIHAN_WUIB.IS_ABSEN as status',
       \DB::raw("CASE WHEN PESERTA_PELATIHAN_WUIB.IS_ABSEN = '9' THEN 'SELESAI' ELSE 'ON PROSES' END as status "),
        \DB::raw('COUNT(profil_peserta.id) as jumlah')
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('PESERTA_PELATIHAN_WUIB', 'PESERTA_PELATIHAN_WUIB.NIK', '=', 'profil_peserta.NIK')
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
        ->groupBy([
          \DB::raw("TO_CHAR(PESERTA_PELATIHAN_WUIB.CREATED_AT, 'YYYY')"),
          'PESERTA_PELATIHAN_WUIB.IS_ABSEN'
        ])
        ->orderBy('PESERTA_PELATIHAN_WUIB.IS_ABSEN', 'desc')
      //  dd(getQueries($query));
      ->get();  

      $years = $query->map(function ($q) {
        return (int) $q->tahun;
      })->prepend(2022)->prepend(2021)->prepend(2020)->prepend(2019)->unique();
  
      $status = $query->map(function ($q) {
        return $q->status;
      })->unique()->values();
  
      $result = $status->map(function ($status) use ($query, $years) {
        $res = $query->where('status', $status);
  
        $stts = $years->map(function ($item) use ($res, $status) {
          $data = $res->firstWhere('tahun', $item);
  
          return [
            'tahun' => $data ? (int) $data->tahun : $item,
            'status' => ucfirst($status),
            'jumlah' => $data ? (int) $data->jumlah : 0,
          ];
        });
        return $stts->values();
      });
  
      return !$result->isEmpty() ? $result : [[]];

  }

  public function pelatihanAPBD($kode_skpd) {
    $query = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_angkatan')
    ->select([
      \DB::raw("TO_CHAR(REF_PELATIHAN_ANGKATAN.MULAI, 'YYYY') as tahun"),
      \DB::raw("'APBD' as jenis"),
      \DB::raw('COUNT(ref_pelatihan_angkatan.id) as jumlah')
    ])
    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    $query = $query->groupBy(\DB::raw("TO_CHAR(REF_PELATIHAN_ANGKATAN.MULAI, 'YYYY')"))
    ->orderBy(\DB::raw("TO_CHAR(REF_PELATIHAN_ANGKATAN.MULAI, 'YYYY')"))
    ->get();

    return $query;
  }

  public function pelatihanKolaborasi($kode_skpd) {
    $query = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_kolaborator')
    ->select([
      \DB::raw("TO_CHAR(REF_PELATIHAN_KOLABORATOR.TANGGAL_PELATIHAN, 'YYYY') as tahun"),
      \DB::raw("'Kolaborasi' as jenis"),
      \DB::raw('COUNT(ref_pelatihan_kolaborator.id) as jumlah')
    ])
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    $query = $query->groupBy(\DB::raw("TO_CHAR(REF_PELATIHAN_KOLABORATOR.TANGGAL_PELATIHAN, 'YYYY')"))
    ->orderBy(\DB::raw("TO_CHAR(REF_PELATIHAN_KOLABORATOR.TANGGAL_PELATIHAN, 'YYYY')"))
    ->get();

    return $query;
  }
  
  public function pelatihanWuib($kode_skpd) {
   
    $query = \DB::connection(config('database.replica'))
    ->table('REF_PELATIHAN_WUIB_ANGKATAN')
    ->select([
      \DB::raw("TO_CHAR(REF_PELATIHAN_WUIB_ANGKATAN.TANGGAL_MULAI_PELATIHAN, 'YYYY') as tahun"),
      \DB::raw("'WUIB' as jenis"),
      \DB::raw('COUNT(REF_PELATIHAN_WUIB_ANGKATAN.id) as jumlah')
    ])
    ->join('ref_pelatihan_wuib','ref_pelatihan_wuib.id','=','REF_PELATIHAN_WUIB_ANGKATAN.PELATIHAN_WUIB_ID')
    ->join('ref_skpd', 'ref_skpd.kode', '=', 'ref_pelatihan_wuib.nama_penyelenggara');
   
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    
    $query = $query->groupBy(\DB::raw("TO_CHAR(REF_PELATIHAN_WUIB_ANGKATAN.TANGGAL_MULAI_PELATIHAN, 'YYYY')"))
    ->orderBy(\DB::raw("TO_CHAR(REF_PELATIHAN_WUIB_ANGKATAN.TANGGAL_MULAI_PELATIHAN, 'YYYY')"))
    //dd(getQueries($query));
     ->get();

    return $query;
  }

  public function pelatihanDilaksanakan($kode_skpd = '') {
    $profil = auth()->user()->profil;

    $apbd = $this->pelatihanAPBD($kode_skpd);
    $kolaborasi = $this->pelatihanKolaborasi($kode_skpd);
    $wuib = $this->pelatihanWuib($kode_skpd);

   // dd($wuib);
    $query1 = $apbd->merge($kolaborasi);
    $query = $query1->merge($wuib);
   //  $query = collect($apbd)->merge($kolaborasi)->merge($wuib);
  //  dd($query);
    
    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    // $type = ['APBD', 'Kolaborasi'];
    $jenis = $query->map(function ($q) {
      return $q->jenis;
    })->unique()->values();

    $result = $jenis->map(function ($status) use ($query, $years) {
      $res = $query->where('jenis', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);
        // return $data;
        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'jenis' => $status,
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return $result->values();
  }

  public function pelatihanHasNoDetails($kode_skpd)
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');
    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') AS tahun"),
      'peserta_tahapan.status',
      \DB::raw("(CASE
                  WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                  WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                  WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                  ELSE peserta_tahapan.status END
                ) as status_asc"),
      \DB::raw('COUNT(profil_peserta.id) AS jumlah')
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
    ->where('ref_tahapan.id', 2)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pelatihan) ')
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pelatihan_kolaborasi)')
    ->whereRaw('profil_peserta.NIK NOT IN(SELECT NIK FROM peserta_pelatihan_wuib)')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'peserta_tahapan.status'
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->orderByRaw("(CASE
                    WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                    WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                    WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                    ELSE peserta_tahapan.status END
                  )")
   // dd(getQueries($query));
    ->get();
   
    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];
  }

  public function pelatihanTiapBulanHasNoDetails($kode_skpd, $tahun)
  {
    $profil = auth()->user()->profil;
    $subQuery = $this->getQueryMonth($tahun);
    $table = \DB::connection(config('database.replica'))->table('profil_peserta');

    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') as tahun"),
      \DB::raw('COUNT(profil_peserta.id) as total'),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw($subQuery)
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('ref_tahapan.id', 2)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pelatihan) ')
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pelatihan_kolaborasi)')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->get();
    // dd($query->toSql(),$query->getBindings());

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }
 


  public function mappingDetailFasilitas($query, $kode_skpd, $bulan = true) {

    $skpd_actives = $this->getSkpdActive($kode_skpd);
    $tahuns = $query->unique('tahun')->values()->pluck('tahun');
   
    $result = [];
    $tahuns->each(function ($tahun) use ($skpd_actives, $query, &$result, $bulan) {
      $data = [];
      $skpd_actives->each(function ($item, $key) use ($query, &$data, $tahun, $bulan) {
        $where = $query->where('tahun', $tahun)
          ->whereIn('skpd_id',  $item['all_ids']);

        $kode_skpd = $item['kode_skpd'];
        $data[$key]['kode_skpd'] = $kode_skpd;
        $data[$key]['skpd'] = $item['skpd'];
        $data[$key]['total'] = $where->sum('total');
      
        $data[$key]['is_skpd'] = (boolean) is_skpd($kode_skpd);

        if($bulan == true){
          collect(range(1, 12))->each(function ($mon) use ($where, &$data, $key, &$tes) {
            $month = str_pad($mon, 2, "0", STR_PAD_LEFT);
            $monthText = strtolower(strftime("%B", mktime(0, 0, 0, $month, 10)));
            $data[$key][$monthText] = $where->sum($monthText);
            return $data;
          });
        }

        return $data;
      });

      $result[$tahun] = $data;
      return $result; 
    });
    return $result;
  }

  public function pelatihanTiapBulanAPBD($kode_skpd = '', $tahun) {
    $subQuery = $this->getSubQueryPerMonth('ref_pelatihan_angkatan.mulai', 'ref_pelatihan_angkatan.id');

    $query = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_angkatan')
    ->select([
      \DB::raw("to_char(ref_pelatihan_angkatan.mulai, 'yyyy') as tahun"),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw('COUNT(ref_pelatihan_angkatan.id) as total'),
      \DB::raw($subQuery),
    ])
    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_angkatan.mulai, 'YYYY')"), $tahun);
    }
    $query = $query->groupBy([
      \DB::raw("to_char(ref_pelatihan_angkatan.mulai, 'yyyy')"),
      'ref_skpd.nama',
      'ref_skpd.id',
    ])
    ->orderBy(\DB::raw("to_char(ref_pelatihan_angkatan.mulai, 'yyyy')"))
    ->get();

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pesertaPelatihanTiapBulanAPBD($kode_skpd = '', $tahun){
    $subQuery = $this->getSubQueryPerMonth('ref_pelatihan_angkatan.mulai', 'ref_pelatihan_angkatan.id');

    $query = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_angkatan')
    ->select([
      \DB::raw("to_char(ref_pelatihan_angkatan.mulai, 'yyyy') as tahun"),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw('COUNT(ref_pelatihan_angkatan.id) as total'),
      \DB::raw($subQuery),
    ])
    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
    ->join('peserta_pelatihan','peserta_pelatihan.pelatihan_angkatan_id','=','ref_pelatihan_angkatan.id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_angkatan.mulai, 'YYYY')"), $tahun);
    }
    $query = $query->groupBy([
      \DB::raw("to_char(ref_pelatihan_angkatan.mulai, 'yyyy')"),
      'ref_skpd.nama',
      'ref_skpd.id',
    ])
    ->orderBy(\DB::raw("to_char(ref_pelatihan_angkatan.mulai, 'yyyy')"))
    ->get();

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pelatihanTiapBulanKolaborasi($kode_skpd = '', $tahun) {
    $subQuery = $this->getSubQueryPerMonth('ref_pelatihan_kolaborator.tanggal_pelatihan', 'ref_pelatihan_kolaborator.id');

    $query = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_kolaborator')
    ->select([
      \DB::raw("to_char(ref_pelatihan_kolaborator.tanggal_pelatihan, 'yyyy') as tahun"),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw('COUNT(ref_pelatihan_kolaborator.id) as total'),
      \DB::raw($subQuery),
    ])
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_kolaborator.tanggal_pelatihan, 'YYYY')"), $tahun);
    }
    $query = $query->groupBy([
      \DB::raw("to_char(ref_pelatihan_kolaborator.tanggal_pelatihan, 'yyyy')"),
      'ref_skpd.nama',
      'ref_skpd.id',
    ])
    ->orderBy(\DB::raw("to_char(ref_pelatihan_kolaborator.tanggal_pelatihan, 'yyyy')"))
   // dd(getQueries($query));
    ->get();


    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pesertaPelatihanTiapBulanKolaborasi($kode_skpd = '', $tahun){

  
    $subQuery = $this->getSubQueryPerMonth('ref_pelatihan_kolaborator.tanggal_pelatihan', 'ref_pelatihan_kolaborator.id');
    $query = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_kolaborator')
    ->select([
      \DB::raw("to_char(ref_pelatihan_kolaborator.tanggal_pelatihan, 'yyyy') as tahun"),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw('COUNT(ref_pelatihan_kolaborator.id) as total'),
      \DB::raw($subQuery),
    ])
    ->join('PESERTA_PELATIHAN_KOLABORASI','PESERTA_PELATIHAN_KOLABORASI.PELATIHAN_KOLAB_ID','=','ref_pelatihan_kolaborator.id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_kolaborator.tanggal_pelatihan, 'YYYY')"), $tahun);
    }
    $query = $query->groupBy([
      \DB::raw("to_char(ref_pelatihan_kolaborator.tanggal_pelatihan, 'yyyy')"),
      'ref_skpd.nama',
      'ref_skpd.id',
    ])
    ->orderBy(\DB::raw("to_char(ref_pelatihan_kolaborator.tanggal_pelatihan, 'yyyy')"))
   // dd(getQueries($query));
    ->get();


    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;

  }

  public function pelatihanTiapBulanWUIB($kode_skpd = '', $tahun){
    $subQuery = $this->getSubQueryPerMonth('ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan', 'ref_pelatihan_wuib_angkatan.id');
    $query = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_wuib_angkatan')
    ->select([
      \DB::raw("to_char(ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan, 'yyyy') as tahun"),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw('COUNT(ref_pelatihan_wuib_angkatan.id) as total'),
      \DB::raw($subQuery),
    ])
    ->join('ref_pelatihan_wuib','ref_pelatihan_wuib.id','=','REF_PELATIHAN_WUIB_ANGKATAN.PELATIHAN_WUIB_ID')
    ->join('ref_skpd', 'ref_skpd.kode', '=', 'ref_pelatihan_wuib.nama_penyelenggara');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan, 'YYYY')"), $tahun);
    }

    $query = $query->groupBy([
      \DB::raw("to_char(ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan, 'yyyy')"),
      'ref_skpd.nama',
      'ref_skpd.id',
    ])
    ->orderBy(\DB::raw("to_char(ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan, 'yyyy')"))
   // dd(getQueries($query));
    ->get();

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;

  }

  public function pesertaPelatihanTiapBulanWUIB($kode_skpd = '', $tahun){
    $subQuery = $this->getSubQueryPerMonth('ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan', 'ref_pelatihan_wuib_angkatan.id');
    $query = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_wuib_angkatan')
    ->select([
      \DB::raw("to_char(ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan, 'yyyy') as tahun"),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw('COUNT(ref_pelatihan_wuib_angkatan.id) as total'),
      \DB::raw($subQuery),
    ])
    ->join('ref_pelatihan_wuib','ref_pelatihan_wuib.id','=','REF_PELATIHAN_WUIB_ANGKATAN.PELATIHAN_WUIB_ID')
    ->join('PESERTA_PELATIHAN_WUIB','PESERTA_PELATIHAN_WUIB.PELATIHAN_WUIB_ID','=','REF_PELATIHAN_WUIB.ID')
    ->join('ref_skpd', 'ref_skpd.kode', '=', 'ref_pelatihan_wuib.nama_penyelenggara');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan, 'YYYY')"), $tahun);
    }

    $query = $query->groupBy([
      \DB::raw("to_char(ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan, 'yyyy')"),
      'ref_skpd.nama',
      'ref_skpd.id',
    ])
    ->orderBy(\DB::raw("to_char(ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan, 'yyyy')"))
   // dd(getQueries($query));
    ->get();

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;

  }

  public function pesertaPendampinganHasNoDetails($kode_skpd)
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');
    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') AS tahun"),
      'peserta_tahapan.status',
      \DB::raw("(CASE
                  WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                  WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                  WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                  ELSE peserta_tahapan.status END
                ) as status_asc"),
      \DB::raw('COUNT(profil_peserta.id) AS jumlah')
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
    ->where('ref_tahapan.id', 6)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pendampingan) ')
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM pendampingan_requests)')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'peserta_tahapan.status'
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->orderByRaw("(CASE
                    WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                    WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                    WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                    ELSE peserta_tahapan.status END
                  )")
    ->get();
    // dd($query->toSql());

    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];

  }

  public function pesertaPendampinganTiapBulanHasNoDetails($kode_skpd, $tahun)
  {
   
    $profil = auth()->user()->profil;
    $subQuery = $this->getQueryMonth($tahun);
    $table = \DB::connection(config('database.replica'))->table('profil_peserta');

    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') as tahun"),
      \DB::raw('COUNT(profil_peserta.id) as total'),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw($subQuery)
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('ref_tahapan.id', 6)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pendampingan) ')
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM pendampingan_requests)')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
     ->get();
   
    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
 
    return $result;
  }

  public function pendampinganDetails($kode_skpd) {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("TO_CHAR(PENDAMPINGAN_REQUESTS.CREATED_AT, 'YYYY') as tahun"),
        'pendampingan_requests.status as status',
        \DB::raw('COUNT(profil_peserta.id) as jumlah')
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('pendampingan_requests', 'pendampingan_requests.peserta_id', '=', 'profil_peserta.id')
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
      ->groupBy([
        \DB::raw("TO_CHAR(pendampingan_requests.created_at, 'YYYY')"),
        'pendampingan_requests.status'
      ])
      ->orderBy('pendampingan_requests.status', 'desc')
      ->get();

    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];
  }

  public function pendampinganTiapBulan($kode_skpd, $tahun) {
  
    $profil = auth()->user()->profil;
    $subQuery = $this->getSubQueryPerMonth('pendampingan_requests.created_at', 'profil_peserta.id');

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("to_char(pendampingan_requests.created_at, 'yyyy') as tahun"),
        'ref_skpd.id as skpd_id',
        'ref_skpd.nama as skpd',
        \DB::raw('COUNT(profil_peserta.id) as total'),
        \DB::raw($subQuery),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('pendampingan_requests', 'pendampingan_requests.peserta_id', '=', 'profil_peserta.id')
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
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(pendampingan_requests.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->groupBy([
      \DB::raw("to_char(pendampingan_requests.created_at, 'yyyy')"),
      'ref_skpd.id',
      'ref_skpd.nama'
    ])
    ->orderBy('ref_skpd.id', 'desc')
    ->get();

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pesertaPerizinanHasNoDetails($kode_skpd)
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');
    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') AS tahun"),
      'peserta_tahapan.status',
      \DB::raw("(CASE
                  WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                  WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                  WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                  ELSE peserta_tahapan.status END
                ) as status_asc"),
      \DB::raw('COUNT(profil_peserta.id) AS jumlah')
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
    ->where('ref_tahapan.id', 7)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_perizinan) ')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'peserta_tahapan.status'
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->orderByRaw("(CASE
                    WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                    WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                    WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                    ELSE peserta_tahapan.status END
                  )")
    ->get();
    // dd($query->toSql());

    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];

  }

  public function perijinanDetails($kode_skpd) {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("TO_CHAR(peserta_perizinan.created_at, 'YYYY') as tahun"),
        \DB::raw('COUNT(profil_peserta.id) as jumlah')
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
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
      ->groupBy([
        \DB::raw("TO_CHAR(peserta_perizinan.created_at, 'YYYY')")
      ])
      ->orderBy(\DB::raw("TO_CHAR(peserta_perizinan.created_at, 'YYYY')"), 'asc')
      ->get();

    $result = $query->map(function ($data) {
      return [
        'tahun' => (int) $data->tahun,
        'jumlah' => (int) $data->jumlah
      ];
    });

    return $result;
  }

  public function perijinanTiapBulan($kode_skpd, $tahun) {
    $profil = auth()->user()->profil;
    $subQuery = $this->getSubQueryPerMonth('peserta_perizinan.created_at', 'profil_peserta.id');

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("TO_CHAR(peserta_perizinan.created_at, 'YYYY') as tahun"),
        'ref_skpd.id as skpd_id',
        'ref_skpd.nama as skpd',
        \DB::raw('COUNT(profil_peserta.id) as total'),
        \DB::raw($subQuery),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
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

    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(peserta_perizinan.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_perizinan.created_at, 'YYYY')"),
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_perizinan.created_at, 'YYYY')"), 'asc')
   // dd(getQueries($query));
    ->get();

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pesertaPerizinanTiapBulanHasNoDetails($kode_skpd, $tahun)
  {
    $profil = auth()->user()->profil;
    $subQuery = $this->getQueryMonth($tahun);
    $table = \DB::connection(config('database.replica'))->table('profil_peserta');

    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') as tahun"),
      \DB::raw('COUNT(profil_peserta.id) as total'),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw($subQuery)
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('ref_tahapan.id', 7)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_perizinan) ')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->get();
    // dd($query->toSql(),$query->getBindings());

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function getJenisPerijinan($kode_skpd)
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'ref_jenis_perizinan.id as kode',
      'ref_jenis_perizinan.nama'
    ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_jenis_perizinan', 'ref_jenis_perizinan.id', '=', 'peserta_perizinan.jenis_perizinan_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
      // return getQueries($query);
      // die();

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
      ->groupBy([
        'ref_jenis_perizinan.id',
        'ref_jenis_perizinan.nama'
      ])
      ->get();

    $result = $query->map(function ($data) {
      return [
        'id' => $data->kode,
        'nama' => $data->nama
      ];
    });

    return $result;
  }

  public function jenisPerijinan($kode_skpd) {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        'ref_jenis_perizinan.kode',
        \DB::raw('COUNT(profil_peserta.id) as jumlah')
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
     // ->join('peserta_tahapan','peserta_tahapan.peserta_id','=','profil_peserta.id')
      ->join('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_jenis_perizinan', 'ref_jenis_perizinan.id', '=', 'peserta_perizinan.jenis_perizinan_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

      $query_nib = \DB::connection(config('database.replica'))
      ->table('PTSP_PERIZINAN_NIB')
      ->select([
        \DB::raw(" 'NIB' as kode"),
        \DB::raw('COUNT(PTSP_PERIZINAN_NIB.NIB) as jumlah')
      ])
      ->leftjoin('profil_peserta','profil_peserta.nik','=','PTSP_PERIZINAN_NIB.NIK')
      ->leftjoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftjoin('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');  

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
      $query_nib = $query_nib->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $profil->id);
      $query_nib = $query_nib->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $profil->id);  
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        $query_nib = $query_nib->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->where('ref_kelompok_sasaran.active', 1)
   //   ->where('REF_JENIS_PERIZINAN.kode','!=','NIB')
      ->groupBy([
        'ref_jenis_perizinan.kode'
      ])
      ->orderBy(\DB::raw('COUNT(profil_peserta.id)'), 'desc')
    // dd(getQueries($query));
     ->get();

     $query_nib = $query_nib
    //  ->where('ref_kelompok_sasaran.active', 1)
      ->get();
      
      $result_nib = $query_nib->map(function ($data_nib) {
        return [
          'kode' => $data_nib->kode,
          'jumlah' => (int) $data_nib->jumlah,
        ];
      });
      

    $result = $query->map(function ($data) {
      return [
        'kode' => $data->kode,
        'jumlah' => (int) $data->jumlah,
      ];
    });

  //  $all_result = $result->merge($result_nib);
  $all_result = $result;

  //  dd($all_result);

    return $all_result;
  }

  public function pemasaranHasNoDetails($kode_skpd)
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');

    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') AS tahun"),
      'peserta_tahapan.status',
      \DB::raw("(CASE
                  WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                  WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                  WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                  ELSE peserta_tahapan.status END
                ) as status_asc"),
      \DB::raw('COUNT(profil_peserta.id) AS jumlah')
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
  //  ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
  //  ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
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
    ->where('ref_tahapan.id', 8)
    ->whereRaw('profil_peserta.nik NOT IN(SELECT nik FROM peserta_events) ')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'peserta_tahapan.status'
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->orderByRaw("(CASE
                    WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                    WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                    WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                    ELSE peserta_tahapan.status END
                  )")
    ->get();

    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];
  }

  public function pemasaranDetails($kode_skpd)
  {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw("TO_CHAR(peserta_events.created_at, 'YYYY') as tahun"),
      'peserta_events.is_validated as status',
      \DB::raw('COUNT(profil_peserta.id) as jumlah')
    ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_events', 'peserta_events.nik', '=', 'profil_peserta.nik')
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
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_events.created_at, 'YYYY')"),
      'peserta_events.is_validated'
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_events.created_at, 'YYYY')"), 'asc')
    ->get();

    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status === null ? 'Belum Diproses' : ($status ? 'Tervalidasi' : 'Ditolak')),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];
  }

  public function eventPemasaran($kode_skpd)
  {
    $date = \Carbon\Carbon::now();
    $currYear = $date->format('Y');

    $query = \DB::connection(config('database.replica'))
    ->table('ref_events')
    ->select([
      \DB::raw("TO_CHAR(ref_events.jadwal_pelaksanaan_mulai, 'YYYY') as tahun"),
      \DB::raw('COUNT(ref_events.id) as jumlah')
    ])
    ->join('profil_admin', 'profil_admin.nrk', '=', 'ref_events.created_by')
    ->join('ref_skpd', function ($join) use ($currYear) {
      $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd')
      ->where('ref_skpd.tahun_aktif', $currYear);
    });

    // if (auth()->user()->isPendamping()) {
    //   $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    // }

    // if (auth()->user()->isKasatpel()) {
    //   $query = $query->where('ref_events.kasatpel', $profil->id);
    // }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
    ->groupBy([
      \DB::raw("TO_CHAR(ref_events.jadwal_pelaksanaan_mulai, 'YYYY')")
    ])
    ->orderBy(\DB::raw("TO_CHAR(ref_events.jadwal_pelaksanaan_mulai, 'YYYY')"), 'asc')
    ->get();

    $result = $query->map(function ($data) {
      return [
        'tahun' => (int) $data->tahun,
        'jumlah' => (int) $data->jumlah
      ];
    });

    return $result;
  }

  public function pemasaranTiapBulan($kode_skpd, $tahun)
  {
    $profil = auth()->user()->profil;
    $subQuery = $this->getSubQueryPerMonth('peserta_events.created_at', 'profil_peserta.id');

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw("TO_CHAR(peserta_events.created_at, 'YYYY') as tahun"),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw('COUNT(profil_peserta.id) as total'),
      \DB::raw($subQuery),
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_events', 'peserta_events.nik', '=', 'profil_peserta.nik')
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
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(peserta_events.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_events.created_at, 'YYYY')"),
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_events.created_at, 'YYYY')"), 'asc')
    ->get();
 
    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    
    return $result;
  }

  public function pemasaranTiapBulanHasNoDetails($kode_skpd, $tahun)
  {
    $profil = auth()->user()->profil;
    $subQuery = $this->getQueryMonth($tahun);
    $table = \DB::connection(config('database.replica'))->table('profil_peserta');

    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') as tahun"),
      \DB::raw('COUNT(profil_peserta.id) as total'),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw($subQuery)
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
   // ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
   

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('ref_tahapan.urutan', 5)
    ->whereRaw('profil_peserta.nik NOT IN(SELECT nik FROM peserta_events) ')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->get();
    // dd($query->toSql(),$query->getBindings());

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pemasaranEorderTiapTahun($kode_skpd, $tahun)
  {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('v_registered_umkm_report')
    ->select([
      \DB::raw("TO_CHAR(v_registered_umkm_report.tahun_terdaftar) as tahun"),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw('COUNT(profil_peserta.id) as total'),
    ])
    ->join('PROFIL_PESERTA','PROFIL_PESERTA.nik','V_REGISTERED_UMKM_REPORT.nik_umkm')
    ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
    ->join('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
    // ->join('v_registered_umkm_report', 'v_registered_umkm_report.nik_umkm', '=', 'profil_peserta.nik')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'PROFIL_PENDAMPING.skpd_id');


    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(v_registered_umkm_report.tahun_terdaftar)"), $tahun);
    }

    $query = $query
    ->groupBy([
      \DB::raw("TO_CHAR(v_registered_umkm_report.tahun_terdaftar)"),
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(v_registered_umkm_report.tahun_terdaftar)"), 'asc')
    ->get();

    $result = $this->mappingDetailFasilitas($query, $kode_skpd, false);

    return $result;
  }

  public function pelaporanKeuanganHasNoDetails($kode_skpd)
  {
    $profil = auth()->user()->profil;
    $table = \DB::connection(config('database.replica'))->table('profil_peserta');

    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') AS tahun"),
      \DB::raw('COUNT(profil_peserta.id) AS jumlah'),
      'peserta_tahapan.status',
      \DB::raw("(CASE
                  WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                  WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                  WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                  ELSE peserta_tahapan.status END
                ) as status_asc"),
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
      ->where('ref_tahapan.id', 9)
      ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_laporan_keuangan) ')
      ->groupBy([
        \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
        'peserta_tahapan.status'
      ])
      ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
      ->orderByRaw("(CASE
                      WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                      WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                      WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                      ELSE peserta_tahapan.status END
                    )")
      ->get();

    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];
  }

  public function pelaporanKeuanganTiapBulanHasNoDetails($kode_skpd, $tahun)
  {
    $profil = auth()->user()->profil;
    $subQuery = $this->getQueryMonth($tahun);
    $table = \DB::connection(config('database.replica'))->table('profil_peserta');

    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') as tahun"),
      \DB::raw('COUNT(profil_peserta.id) as total'),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw($subQuery)
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('ref_tahapan.id', 9)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_laporan_keuangan) ')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->get();
    // dd($query->toSql(),$query->getBindings());

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pelaporanKeuanganDetails($kode_skpd) {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        'peserta_kelompok_sasaran.periode as tahun',
        \DB::raw('COUNT(v_dashboard_utama_laporan_keuangan.peserta_id) as jumlah')
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      // ->join('peserta_laporan_keuangan', 'peserta_laporan_keuangan.peserta_id', '=', 'profil_peserta.id')
      ->join('v_dashboard_utama_laporan_keuangan', 'profil_peserta.id', '=', 'v_dashboard_utama_laporan_keuangan.peserta_id')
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
      ->groupBy([
        'peserta_kelompok_sasaran.periode'
      ])
      ->orderBy('peserta_kelompok_sasaran.periode', 'asc')
      ->get();

    $result = $query->map(function ($data) {
      return [
        'tahun' => (int) $data->tahun,
        'jumlah' => (int) $data->jumlah
      ];
    });

    return $result;
  }

  public function pelaporanKeuanganTiapBulan($kode_skpd) {
    $profil = auth()->user()->profil;
    $subQuery = $this->getSubQueryPerMonth('v_dashboard_utama_laporan_keuangan.created_at', 'profil_peserta.id');

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        'peserta_kelompok_sasaran.periode as tahun',
        'ref_skpd.id as skpd_id',
        'ref_skpd.nama as skpd',
        \DB::raw('COUNT(v_dashboard_utama_laporan_keuangan.peserta_id) as total'),
        \DB::raw($subQuery),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      // ->join('peserta_laporan_keuangan', 'peserta_laporan_keuangan.peserta_id', '=', 'profil_peserta.id')
      ->join('v_dashboard_utama_laporan_keuangan', 'profil_peserta.id', '=', 'v_dashboard_utama_laporan_keuangan.peserta_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $profil->id);
    }
    if (!empty($tahun)) {
      $query = $query->where('peserta_kelompok_sasaran.periode', $tahun);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->groupBy([
      'peserta_kelompok_sasaran.periode',
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy('peserta_kelompok_sasaran.periode', 'asc')
    ->get();

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pesertaHasNotDetails($kode_skpd)
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');

    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') AS tahun"),
      'peserta_tahapan.status',
      \DB::raw("(CASE
                  WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                  WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                  WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                  ELSE peserta_tahapan.status END
                ) as status_asc"),
      \DB::raw('COUNT(profil_peserta.id) AS jumlah')
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
    ->where('ref_tahapan.id', 10)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pemodalan) ')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'peserta_tahapan.status'
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->orderByRaw("(CASE
                    WHEN peserta_tahapan.status = 'persiapan' THEN '0'
                    WHEN peserta_tahapan.status = 'terverifikasi' THEN '1'
                    WHEN peserta_tahapan.status = 'tervalidasi' THEN '2'
                    ELSE peserta_tahapan.status END
                  )")
    ->get();
    // dd($query->toSql());

    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];


  }

  public function pemodalanDetails($kode_skpd) {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'peserta_kelompok_sasaran.periode as tahun',
      'v_dashboard_utama_pemodalan.status',
      \DB::raw('COUNT(v_dashboard_utama_pemodalan.peserta_id) as jumlah')
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    //->join('peserta_pemodalan', 'peserta_pemodalan.peserta_id', '=', 'profil_peserta.id')
    ->join('v_dashboard_utama_pemodalan', 'profil_peserta.id', '=', 'v_dashboard_utama_pemodalan.peserta_id')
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
    ->groupBy([
      'peserta_kelompok_sasaran.periode',
      'v_dashboard_utama_pemodalan.status'
    ])
    ->orderBy('peserta_kelompok_sasaran.periode', 'asc')
    ->get();

    $years = $query->map(function ($q) {
      return (int) $q->tahun;
    })->unique();

    $status = $query->map(function ($q) {
      return $q->status;
    })->unique()->values();

    $result = $status->map(function ($status) use ($query, $years) {
      $res = $query->where('status', $status);

      $stts = $years->map(function ($item) use ($res, $status) {
        $data = $res->firstWhere('tahun', $item);

        return [
          'tahun' => $data ? (int) $data->tahun : $item,
          'status' => ucfirst($status),
          'jumlah' => $data ? (int) $data->jumlah : 0,
        ];
      });
      return $stts->values();
    });

    return !$result->isEmpty() ? $result : [[]];
  }

  public function getQueryMonth($tahun)
  {
    $months = collect(array_reduce(range(1, 12), function ($res, $m) use ($tahun) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);

      $res[$month] = \DB::raw("count(case when to_char(peserta_tahapan.created_at , 'mm' ) = " . $month ." THEN profil_peserta.id  else null end) as " . strtolower(strftime("%B", mktime(0, 0, 0, $month, 10))) . "");
      return $res;
    }));
    $months = implode(', ', $months->toArray());
    return $months;
  }

  public function pesertaTidakAdaDetail($kode_skpd, $tahun)
  {
    $profil = auth()->user()->profil;
    $subQuery = $this->getQueryMonth($tahun);
    $table = \DB::connection(config('database.replica'))->table('profil_peserta');

    $query = $table->select([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY') as tahun"),
      \DB::raw('COUNT(profil_peserta.id) as total'),
      'ref_skpd.id as skpd_id',
      'ref_skpd.nama as skpd',
      \DB::raw($subQuery)
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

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
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('ref_tahapan.id', 10)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pemodalan) ')
    ->groupBy([
      \DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"),
      'ref_skpd.id',
      'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(peserta_tahapan.created_at, 'YYYY')"), 'asc')
    ->get();
    // dd($query->toSql(),$query->getBindings());

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }

  public function pemodalanTiapBulan($kode_skpd, $tahun) {
    $profil = auth()->user()->profil;
    $subQuery = $this->getSubQueryPerMonth('v_dashboard_utama_pemodalan.created_at', 'profil_peserta.id');

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
        \DB::raw("TO_CHAR(v_dashboard_utama_pemodalan.created_at, 'YYYY') as tahun"),
        'ref_skpd.id as skpd_id',
        'ref_skpd.nama as skpd',
        \DB::raw('COUNT(v_dashboard_utama_pemodalan.peserta_id) as total'),
        \DB::raw($subQuery),
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    // ->join('peserta_pemodalan', 'peserta_pemodalan.peserta_id', '=', 'profil_peserta.id')
    ->join('v_dashboard_utama_pemodalan', 'profil_peserta.id', '=', 'v_dashboard_utama_pemodalan.peserta_id')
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
    if (!empty($tahun)) {
      $query = $query->where(\DB::raw("TO_CHAR(v_dashboard_utama_pemodalan.created_at, 'YYYY')"), $tahun);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->groupBy([
      \DB::raw("TO_CHAR(v_dashboard_utama_pemodalan.created_at, 'YYYY')"),
        'ref_skpd.id',
        'ref_skpd.nama',
    ])
    ->orderBy(\DB::raw("TO_CHAR(v_dashboard_utama_pemodalan.created_at, 'YYYY')"), 'asc')
    ->get();

    $result = $this->mappingDetailFasilitas($query, $kode_skpd);
    return $result;
  }
}
