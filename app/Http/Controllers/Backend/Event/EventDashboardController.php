<?php

namespace App\Http\Controllers\Backend\Event;

use Illuminate\Http\Request;
use App\Http\Controllers\Backend\BackendController;
use App\Models\EventPesertaIndikator;
use App\Models\Events;
use App\Models\EventStakeholder;
use App\Models\JenisUsaha;
use App\Models\PesertaEvent;
use App\Models\Skpd;
use App\Utils\RequestSearchQuery;
use Carbon\Carbon;

class EventDashboardController extends BackendController
{
  // BAR
  // --------------------------------------
  public function allEvent($year)
  {
    $cache_key = Events::CACHE_TAG . '-allev-' . $year;
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventPesertaIndikator::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year) {
      $query = Events::select(
        'ref_events.nama_event',
        'ref_events.jumlah_pengunjung',
        \DB::raw("SUM(ref_events.jumlah_pengunjung) pengunjung,count(peserta_events.id) tenant,SUM(event_peserta_indikators.omset) omset,SUM(event_peserta_indikators.jumlah_transaksi) transaksi")
      )
        ->join('event_stakeholder', 'event_stakeholder.event_id', 'ref_events.id')
        ->join('peserta_events', 'peserta_events.stakeholder_id', 'event_stakeholder.id')
        ->join('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', 'peserta_events.id')
        ->where('event_peserta_indikators.is_validated', 1)
        ->whereYear('jadwal_pelaksanaan_mulai', $year)
        ->groupBy('ref_events.id', 'ref_events.nama_event', 'ref_events.jumlah_pengunjung')
        ->get();

      $result = $query->map(function ($q) {
        return [
          'nama_event' => $q->nama_event,
          'omset' => $q->omset ? $q->omset : 0,
          'tenant' => $q->tenant ? $q->tenant : 0,
          'pengunjung' => $q->jumlah_pengunjung ? $q->jumlah_pengunjung : 0,
          'transaksi' => $q->transaksi ? $q->transaksi : 0,
        ];
      });

      return $result;
    });

    return $data;
  }

  public function indikatorEvent($year)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $cache_key = Events::CACHE_TAG . '-indev-' . $year;
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $cache_key = Events::CACHE_TAG . '-indev-' . $year . $kode_skpd;
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventPesertaIndikator::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {
      $groupby = config('database.default') == 'mysql' ? 'bulan' : \DB::raw("TO_CHAR(ref_events.jadwal_pelaksanaan_mulai, 'YYYY-MONTH')");
      $select = config('database.default') == 'mysql' ? \DB::raw("
      SUM(event_peserta_indikators.omset) omset,
      SUM(event_peserta_indikators.jumlah_transaksi) transaksi,
      SUM(ref_events.jumlah_pengunjung) pengunjung,
      DATE_FORMAT(ref_events.jadwal_pelaksanaan_mulai,'%Y-%m') bulan
      ") : \DB::raw("
      SUM(event_peserta_indikators.omset) omset,
      SUM(event_peserta_indikators.jumlah_transaksi) transaksi,
      SUM(ref_events.jumlah_pengunjung) pengunjung,
      TO_CHAR(ref_events.jadwal_pelaksanaan_mulai, 'YYYY-MONTH') bulan
      ");
      $query = Events::select(
        $select
      )
        ->leftjoin('event_stakeholder', 'event_stakeholder.event_id', 'ref_events.id')
        ->leftjoin('peserta_events', 'peserta_events.stakeholder_id', 'event_stakeholder.id')
        ->leftjoin('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', 'peserta_events.id')

        ->leftjoin('profil_admin', 'profil_admin.id', 'ref_events.created_by')
        ->leftjoin('ref_skpd', 'ref_skpd.kode', 'profil_admin.kode_skpd');

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }

      if ($year == 'all') {
        $query = $query->groupBy($groupby)
          ->get();
      } else {
        $query = $query->whereYear('ref_events.jadwal_pelaksanaan_mulai', $year)
          ->groupBy($groupby)
          ->get();
      }

      $result = $query->map(function ($q) {
        return [
          'bulan' => Carbon::parse($q->bulan)->format('M'),
          'omset' => $q->omset ? $q->omset : 0,
          'transaksi' => $q->transaksi ? $q->transaksi : 0,
          'pengunjung' => $q->pengunjung ? $q->pengunjung : 0,
          'date' => $q->bulan,
        ];
      });

      return $result;
    });

    return $data;
  }

  public function topEvent($year)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $cache_key = Events::CACHE_TAG . '-topev-' . $year;
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $cache_key = Events::CACHE_TAG . '-topev-' . $year . $kode_skpd;
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventPesertaIndikator::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {
      $query = Events::select('ref_events.nama_event', \DB::raw("SUM(event_peserta_indikators.omset) jumlah"))
        ->leftJoin('event_stakeholder', 'event_stakeholder.event_id', 'ref_events.id')
        ->leftJoin('peserta_events', 'peserta_events.stakeholder_id', 'event_stakeholder.id')
        ->leftJoin('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', 'peserta_events.id')

        ->leftjoin('profil_admin', 'profil_admin.id', 'ref_events.created_by')
        ->leftjoin('ref_skpd', 'ref_skpd.kode', 'profil_admin.kode_skpd');

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }

      if ($year == 'all') {
        $query = $query->where('event_peserta_indikators.is_validated', 1)
          ->orderBy('jumlah', 'desc')
          ->groupBy('ref_events.id', 'ref_events.nama_event')
          ->limit(5)
          ->get();
      } else {
        $query = $query->where('event_peserta_indikators.is_validated', 1)
          ->whereYear('jadwal_pelaksanaan_mulai', $year)
          ->orderBy('jumlah', 'desc')
          ->groupBy('ref_events.id', 'ref_events.nama_event')
          ->limit(5)
          ->get();
      }


      $result = $query->map(function ($q) {
        return [
          'nama_event' => $q->nama_event,
          'jumlah' => $q->jumlah ? $q->jumlah : 0
        ];
      });

      return $result;
    });

    return $data;
  }

  public function topUmkm($year)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $cache_key = Events::CACHE_TAG . '-topumkm-' . $year;
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $cache_key = Events::CACHE_TAG . '-topumkm-' . $year . $kode_skpd;
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventPesertaIndikator::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {
      $query = PesertaEvent::select('peserta_events.nama', 'peserta_events.nama_usaha', \DB::raw('sum(event_peserta_indikators.omset) as jumlah'))
        ->join('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', 'peserta_events.id')
        ->join('event_stakeholder', 'event_stakeholder.id', 'peserta_events.stakeholder_id')
        ->join('ref_events', 'ref_events.id', 'event_stakeholder.event_id')
        ->leftjoin('profil_admin', 'profil_admin.id', 'ref_events.created_by')
        ->leftjoin('ref_skpd', 'ref_skpd.kode', 'profil_admin.kode_skpd');

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }

      if ($year == 'all') {
        $query = $query->groupBy('peserta_events.nama_usaha', 'peserta_events.nik', 'peserta_events.nama', 'ref_events.jadwal_pelaksanaan_mulai')
          ->limit(5)
          ->orderBy('jumlah', 'desc')
          ->get();
      } else {
        $query = $query->whereYear('ref_events.jadwal_pelaksanaan_mulai', $year)
          ->groupBy('peserta_events.nama_usaha', 'peserta_events.nik', 'peserta_events.nama', 'ref_events.jadwal_pelaksanaan_mulai')
          ->limit(5)
          ->orderBy('jumlah', 'desc')
          ->get();
      }

      $result = $query->map(function ($d) {
        return ['nama_umkm' => $d->nama_usaha ? $d->nama_usaha : $d->nama, 'jumlah' => $d->jumlah];
      });

      return $result;
    });

    return $data;
  }

  //PIE
  // --------------------------------------
  public function jenisUsaha($year)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $cache_key = Events::CACHE_TAG . '-jenisusaha-' . $year;
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $cache_key = Events::CACHE_TAG . '-jenisusaha-' . $year . $kode_skpd;
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventPesertaIndikator::CACHE_TAG, EventStakeholder::CACHE_TAG, JenisUsaha::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {
      $query = PesertaEvent::select('jenis_usaha', \DB::raw('count(*) as jumlah'))
        ->join('event_stakeholder', 'event_stakeholder.id', 'peserta_events.stakeholder_id')
        ->join('ref_events', 'ref_events.id', 'event_stakeholder.event_id')
        ->leftjoin('profil_admin', 'profil_admin.id', 'ref_events.created_by')
        ->leftjoin('ref_skpd', 'ref_skpd.kode', 'profil_admin.kode_skpd');

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }

      if ($year == 'all') {
        $query = $query->groupBy('peserta_events.jenis_usaha')
          ->get();
      } else {
        $query = $query->whereYear('jadwal_pelaksanaan_mulai', $year)
          ->groupBy('peserta_events.jenis_usaha')
          ->get();
      }

      $result = $query->map(function ($d) {
        $jenis = JenisUsaha::where('id', $d->jenis_usaha)->first();

        $nama_jenis = 'Lain-lain';
        if ($jenis) {
          $nama_jenis = explode('dan', $jenis->nama);
          $nama_jenis = implode("dan\n", $nama_jenis);
          $nama_jenis = explode(', ', $nama_jenis);
          $nama_jenis = implode(",\n", $nama_jenis);
        }
        return ['jenis_usaha' => $nama_jenis, 'jumlah' => $d->jumlah];
      });

      return $result;
    });

    return $data;
  }

  public function skpdPembina($year)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $cache_key = Events::CACHE_TAG . '-skpdpem-' . $year;
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $cache_key = Events::CACHE_TAG . '-skpdpem-' . $year . $kode_skpd;
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventStakeholder::CACHE_TAG, Skpd::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {
      $query = PesertaEvent::select('skpd_pembina', \DB::raw('count(*) as jumlah'))

        ->join('event_stakeholder', 'event_stakeholder.id', 'peserta_events.stakeholder_id')
        ->join('ref_events', 'ref_events.id', 'event_stakeholder.event_id')
        ->leftjoin('profil_admin', 'profil_admin.id', 'ref_events.created_by')
        ->leftjoin('ref_skpd', 'ref_skpd.kode', 'profil_admin.kode_skpd');

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }

      if ($year == 'all') {
        $query = $query->groupBy('peserta_events.skpd_pembina')
          ->get();
      } else {
        $query = $query->whereYear('ref_events.jadwal_pelaksanaan_mulai', $year)
          ->groupBy('peserta_events.skpd_pembina')
          ->get();
      }

      $result = $query->map(function ($d) {
        $skpd = Skpd::where('id', $d->skpd_pembina)->first();
        $nama_skpd = explode('DAN', $skpd->nama);
        $nama_skpd = implode("\nDAN", $nama_skpd);
        $nama_skpd = explode(', ', $nama_skpd);
        $nama_skpd = implode(",\n", $nama_skpd);
        return ['skpd' => $nama_skpd, 'jumlah' => $d->jumlah];
      });

      return $result;
    });

    return $data;
  }


  // SKPD Pembina EOrder START
  public function skpdPembinaEorder($year)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $cache_key = Events::CACHE_TAG . '-skpdpemeor-' . $year;
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $cache_key = Events::CACHE_TAG . '-skpdpemeor-' . $year . $kode_skpd;
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventStakeholder::CACHE_TAG, Skpd::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {
      $query = \DB::connection(config('database.replica'))->table('V_REGISTERED_UMKM_REPORT');
      $query = $query->select([
        'ref_skpd.id as id',
        // 'ref_skpd.nama as nama_skpd',
        \DB::raw('count(*) AS jumlah')
      ]);

        $query = $query->leftjoin('profil_peserta', 'profil_peserta.nik', 'v_registered_umkm_report.nik_umkm')
        ->leftjoin('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','profil_peserta.id')
        ->leftjoin('profil_pendamping','profil_pendamping.id','peserta_kelompok_sasaran.pendamping_id')
        ->leftjoin('ref_skpd', 'ref_skpd.id', 'profil_pendamping.skpd_id')
        ;

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kodeskpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kodeskpd);
        }
      }

      if ($year == 'all') {
        $query = $query->groupBy('ref_skpd.id')
          ->get();
      } else {
        $query = $query->where('v_registered_umkm_report.tahun_terdaftar', $year)
          ->groupBy('ref_skpd.id')
          ->get();
      }

      $allskpd = $this->getSkpdActive($kode_skpd);
      // dd($allskpd);

      // $result = [];
      $allskpd->each(function ($item, $key) use ($query, &$result) {
        $where = $query->whereIn('id',  $item['all_ids']);
        $kode_skpd = $item['kode_skpd'];

        $result[$key]['kode_skpd'] = $kode_skpd;
        $result[$key]['skpdlegend'] = $item['akronim'].':('.number_format($where->sum('jumlah')).' UMKM)';
        $result[$key]['jumlah'] = $where->sum('jumlah');
        $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);
        // return ['nama_skpd' => $item['skpd']/*.'('.$tahun_aktif.')'*/, 'jumlah' => $where->sum('jumlah'), 'tahun_aktif' => '2022'];
        // return $result;
      });
      // dd($result);

      return $result;
    });

    return $data;
  }
  // SKPD Pembina EOrder END

  // TOP 5 E-Order/SKPD START
  public function topEorder($year)
  {
    // dd($year);
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $cache_key = Events::CACHE_TAG . '-topeorskpd-' . $year;
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $cache_key = Events::CACHE_TAG . '-topeorskpd-' . $year . $kode_skpd;
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventPesertaIndikator::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {
      $query = \DB::connection(config('database.replica'))->table('v_transaction_report');

      if (!empty($kode_skpd)) {
        $query = $query->select([
          'ref_skpd.id as id_case',
          \DB::raw('sum(v_transaction_report.total_harga) as jumlah')
        ]);
      }
      else{
        $query = $query->select([
        \DB::raw('(case when ref_skpd.id_induk = 0 then ref_skpd.id else ref_skpd.id_induk end)as id_case'),
        \DB::raw('sum(v_transaction_report.total_harga) jumlah')
        ]);
      }

        $query = $query
        ->leftjoin('v_registered_umkm_report','v_registered_umkm_report.id_umkm','v_transaction_report.id_umkm')
        ->leftjoin('profil_peserta', 'profil_peserta.nik', 'v_registered_umkm_report.nik_umkm')
        ->leftjoin('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','profil_peserta.id')

        ->leftjoin('profil_pendamping','profil_pendamping.id','peserta_kelompok_sasaran.pendamping_id')
        ->leftjoin('ref_skpd', 'ref_skpd.id', 'profil_pendamping.skpd_id')
        ;

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kodeskpd = str_replace('000', '%', $kode_skpd);
          $query = $query
          ->where('ref_skpd.kode', 'like', $kodeskpd);
        }
      }

      if ($year == 'all') {
        if (!empty($kode_skpd)) {
          $query = $query
          ->whereRaw(\DB::raw('(CASE WHEN ref_skpd.ID_INDUK=0 THEN ref_skpd.ID ELSE ref_skpd.ID_INDUK end)>0', 0))
          ->orderBy('jumlah', 'desc')
          ->groupBy('ref_skpd.id')
          ->get();
        }
        else{
          $query = $query
          ->whereRaw(\DB::raw('(CASE WHEN ref_skpd.ID_INDUK=0 THEN ref_skpd.ID ELSE ref_skpd.ID_INDUK end)>0', 0))
          ->orderBy('jumlah', 'desc')
          ->groupBy('ref_skpd.id', \DB::raw('(case when ref_skpd.id_induk = 0 then ref_skpd.id else ref_skpd.id_induk end)'))
          ->get();
        }
      } else {
        $query = $query
          ->where('tahun_transaksi', $year)
          ->whereRaw(\DB::raw('(CASE WHEN ref_skpd.ID_INDUK=0 THEN ref_skpd.ID ELSE ref_skpd.ID_INDUK end)>0', 0))
          ->orderBy('jumlah', 'desc')
          ->groupBy('ref_skpd.id', \DB::raw('(case when ref_skpd.id_induk = 0 then ref_skpd.id else ref_skpd.id_induk end)'))
          ->get();
      }

      // dd($query->toSql(), $query->getBindings());
      $allskpd = $this->getSkpdActive($kode_skpd);
      // dd($allskpd);

      // $result = [];
      $allskpd->each(function ($item, $key) use ($query, &$result) {
        $where = $query->whereIn('id_case',  $item['all_ids']);
        $kode_skpd = $item['kode_skpd'];

        $result[$key]['kode_skpd'] = $kode_skpd;
        $result[$key]['nama_skpd'] = $item['akronim'];
        $result[$key]['jumlah'] = $where->sum('jumlah');
        $result[$key]['is_skpd'] = (bool) is_skpd($kode_skpd);
        // return ['nama_skpd' => $item['skpd']/*.'('.$tahun_aktif.')'*/, 'jumlah' => $where->sum('jumlah'), 'tahun_aktif' => '2022'];
        // return $result;
      });

      // dd($result);

      return $result;
    });

    return $data;
  }
  // TOP 5 E-Order/SKPD END


    // TOP 5 E-Order/UMKM START
    public function topUmkmEorder($year)
    {
      $skpd = null;
      try {
        $skpd = auth()->user()->profil->skpd;
      } catch (\Throwable $th) {
        //throw $th;
      }
      $kode_skpd = $skpd ? $skpd->kode : '';

      $cache_key = Events::CACHE_TAG . '-topeorumkm-' . $year;
      if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
        $cache_key = Events::CACHE_TAG . '-topeorumkm-' . $year . $kode_skpd;
      }
      $cache_time = config('cache.timeout', 60 * 24 * 7);
      $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventPesertaIndikator::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {
        $query = \DB::connection(config('database.replica'))->table('v_transaction_report');

        $query = $query->select([
          'v_registered_umkm_report.nama_umkm',
          \DB::raw('sum(v_transaction_report.total_harga) jumlah')
        ]);

          $query = $query
          ->leftjoin('v_registered_umkm_report','v_registered_umkm_report.id_umkm','v_transaction_report.id_umkm')
          ->leftjoin('profil_peserta', 'profil_peserta.nik', 'v_registered_umkm_report.nik_umkm')
          ->leftjoin('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','profil_peserta.id')

          ->leftjoin('profil_pendamping','profil_pendamping.id','peserta_kelompok_sasaran.pendamping_id')
          ->leftjoin('ref_skpd', 'ref_skpd.id', 'profil_pendamping.skpd_id')
          ;

        if (!empty($kode_skpd)) {
          if (!auth()->user()->isAdminUmkm()) {
            $kode_skpd = str_replace('000', '%', $kode_skpd);
            $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
          }
        }

        if ($year == 'all') {
          $query = $query
            // ->where('event_peserta_indikators.is_validated', 1)
            ->orderBy('jumlah', 'desc')
            ->groupBy('v_registered_umkm_report.id_umkm', 'v_registered_umkm_report.nama_umkm')
            ->limit(5)
            ->get();
        } else {
          $query = $query
            // ->where('event_peserta_indikators.is_validated', 1)
            ->where('tahun_transaksi', $year)
            ->orderBy('jumlah', 'desc')
            ->groupBy('v_registered_umkm_report.id_umkm', 'v_registered_umkm_report.nama_umkm')
            ->limit(5)
            ->get();
        }


        $result = $query->map(function ($q) {
          return [
            'nama_umkm' => $q->nama_umkm,
            'jumlah' => $q->jumlah ? $q->jumlah : 0
          ];
        });

        return $result;
      });

      return $data;
    }
    // TOP 5 E-Order/UMKM END


  // Peserta Eorder PKT/NON PKT START
  public function pesertaEventEorder($year)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $cache_key = Events::CACHE_TAG . '-peseor-' . $year;
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $cache_key = Events::CACHE_TAG . '-peseor-' . $year . $kode_skpd;
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {

    $query = \DB::connection(config('database.replica'))->table('V_REGISTERED_UMKM_REPORT');

    $query = $query->select([
      \DB::raw('count( V_REGISTERED_UMKM_REPORT.id ) AS jumlah_peserta'),
      \DB::raw('count( REF_SKPD.id ) AS jumlah_peserta_jakpre_di_eo')
    ]);
    $query = $query
    ->leftjoin('profil_peserta', 'profil_peserta.nik', 'v_registered_umkm_report.nik_umkm')
    ->leftjoin('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','profil_peserta.id')
    ->leftjoin('profil_pendamping','profil_pendamping.id','peserta_kelompok_sasaran.pendamping_id')
    ->leftjoin('ref_skpd', 'ref_skpd.id', 'profil_pendamping.skpd_id');

    // return $query;

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }

      if ($year == 'all') {
        $query = $query
          // ->groupBy('ref_skpd.id')
          ->get();
      } else {
        $query = $query
          // ->where('v_registered_umkm_report.tahun_terdaftar', $year)
          // ->groupBy('ref_skpd.id')
          ->get();
      }


      $result1 = $query->map(function ($d) {
        $jenis = 'pkt';
        return ['jenis_peserta' => $jenis, 'jumlah' => $d->jumlah_peserta_jakpre_di_eo];
      });
      $result2 = $query->map(function ($d) {
        $jenis = 'non-pkt';
        return ['jenis_peserta' => $jenis, 'jumlah' => $d->jumlah_peserta - $d->jumlah_peserta_jakpre_di_eo];
      });

      $result = $result1->merge($result2);
      return $result;
    });

    return $data;
  }
  // Peserta EOrder PKT/NON PKT END


  public function pesertaEvent($year)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';

    $cache_key = Events::CACHE_TAG . '-pesev-' . $year;
    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $cache_key = Events::CACHE_TAG . '-pesev-' . $year . $kode_skpd;
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($year, $kode_skpd) {
      $query = PesertaEvent::select('terdaftar_pkt as jenis_peserta', \DB::raw('count(peserta_events.terdaftar_pkt) as jumlah'))

        ->join('event_stakeholder', 'event_stakeholder.id', 'peserta_events.stakeholder_id')
        ->join('ref_events', 'ref_events.id', 'event_stakeholder.event_id')
        ->leftjoin('profil_admin', 'profil_admin.id', 'ref_events.created_by')
        ->leftjoin('ref_skpd', 'ref_skpd.kode', 'profil_admin.kode_skpd');

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }

      if ($year == 'all') {
        $query = $query->groupBy('peserta_events.terdaftar_pkt')
          ->get();
      } else {
        $query = $query->whereYear('ref_events.jadwal_pelaksanaan_mulai', $year)
          ->groupBy('peserta_events.terdaftar_pkt')
          ->get();
      }


      $result = $query->map(function ($d) {
        $jenis = $d->jenis_peserta ? 'PKT' : 'Non PKT';

        return ['jenis_peserta' => $jenis, 'jumlah' => $d->jumlah];
      });

      return $result;
    });

    return $data;
  }

  public function searchEvent(Request $request)
  {
    $year = Carbon::parse($request->tahun)->format('Y');
    $month = Carbon::parse($request->tahun)->format('m');

    $query = Events::whereMonth('jadwal_pelaksanaan_mulai', $month)
      ->whereYear('jadwal_pelaksanaan_mulai', $year);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_events.*'
    ]);

    return $requestSearchQuery->result([
      'ref_events.*'
    ]);
  }
}
