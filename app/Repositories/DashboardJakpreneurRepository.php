<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\ProfilPesertaMin;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\ProfilPesertaMinBangetResource;
use App\Models\ProfilPeserta;
use DB;

/**
 * Class EloquentPesertaPraPktRepository.
 */
class DashboardJakpreneurRepository extends BackendController
{
  public function statistikPeserta($kode_skpd = '') {
    $profil = auth()->user()->profil;
  // dd($profil);exit;
    $pra = $this->statistikPraPkt($kode_skpd);

    $detail_nonaktif_pra = $this->statistikDetailPesertaPraPKTNonaktif($kode_skpd);
    $detail_peserta = $this->statistikDetailPesertaNonaktif($kode_skpd);
    $reference = \DB::connection(config('database.replica'))->table('ref_general')->where('jenis_referensi', 6)->get();
    $detail_peserta_nonaktif = $reference->map(function($data) use ($detail_peserta) {
      $result = $detail_peserta->where('kategori_id', $data->id)->count();
      return [
        'nama' => $data->nama,
        'description' => $data->description,
        'icon' => $data->code ? $data->code : 'square',
        'jumlah' => $result
      ];
    });

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw('COUNT(profil_peserta.id) as total_peserta'),
      \DB::raw('COUNT(CASE WHEN profil_peserta.active = 1 THEN 1 END) as peserta_aktif'),
      \DB::raw('COUNT(CASE WHEN profil_peserta.active = 0 THEN 1 END) as peserta_nonaktif'),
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
   // dd(getQueries($query));
    ->first();

    $all = collect($query)->merge(collect($pra));
    $total = $all['peserta_aktif']+$all['peserta_nonaktif']+$all['pra_pkt_aktif'];
   // $total = $all['peserta_aktif']+$all['peserta_nonaktif'];

    return [
      "total_peserta" => $total,
      "peserta_aktif" => (int) $all['peserta_aktif'],
      "peserta_nonaktif" => (int) $all['peserta_nonaktif'],
      "pra_pkt" => (int) $all['pra_pkt'],
      "pra_pkt_aktif" => (int) $all['pra_pkt_aktif'],
      "pra_pkt_nonaktif" => (int) $all['pra_pkt_nonaktif'],
      "detail_nonaktif" => $detail_peserta_nonaktif,
      "detail_nonaktif_pra" => $detail_nonaktif_pra
    ];
  }

  public function statistikPraPkt($kode_skpd = '') {
    $query = \DB::connection(config('database.replica'))
    ->table('peserta_pra_pkt')
    ->select([
      \DB::raw('COUNT(peserta_pra_pkt.id) as pra_pkt'),
      \DB::raw('COUNT(CASE WHEN peserta_pra_pkt.is_active = 1 THEN 1 END) as pra_pkt_aktif'),
      \DB::raw('COUNT(CASE WHEN peserta_pra_pkt.is_active = 0 THEN 1 END) as pra_pkt_nonaktif'),
    ])
    ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
    ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd, false);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query->where('ref_tahapan.active', true)
    ->where('ref_kelompok_sasaran.active', true)
    ->where('ref_skpd.tahun_aktif', 2019)
    ->where('peserta_pra_pkt.terdaftar_pkt', 0)
    // ->where('peserta_pra_pkt.is_active', 1)
    ->first();

    return $query;
  }

  public function statistikDetailPesertaNonaktif($kode_skpd = '') {
    $profil = auth()->user()->profil;
    $query = \DB::table('peserta_aktif_history as peserta_history')
    ->select([
      'peserta_history.peserta_id',
      'peserta_history.kategori_id'
    ])
    ->leftJoin('peserta_aktif_history as peserta_history_join', function ($join) {
      $join->on('peserta_history.kategori_id', '=', 'peserta_history_join.kategori_id')
      ->whereRaw(\DB::raw('peserta_history.created_at < peserta_history_join.created_at'));
    })
    ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_history.peserta_id')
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
    ->where('profil_peserta.active', 0)
    ->where('ref_kelompok_sasaran.active', 1)
    ->groupBy([
      'peserta_history.peserta_id',
      'peserta_history.kategori_id'
    ])
    ->orderBy('peserta_history.peserta_id', 'DESC')
    ->get();

    return $query;
  }

  public function statistikDetailPesertaPraPKTNonaktif($kode_skpd = '') {
    $query = \DB::connection(config('database.replica'))
      ->table('peserta_pra_pkt')
      ->select([
        \DB::raw('TO_CHAR(peserta_pra_pkt.keterangan) as keterangan'),
        \DB::raw('COUNT(peserta_pra_pkt.id) as jumlah'),
      ])
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
      ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd, false);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query->where('ref_tahapan.active', true)
      ->where('ref_kelompok_sasaran.active', true)
      ->where('ref_skpd.tahun_aktif', 2019)
      ->where('peserta_pra_pkt.terdaftar_pkt', 0)
      ->where('peserta_pra_pkt.is_active', 0)
      ->groupBy([
        \DB::raw('TO_CHAR(peserta_pra_pkt.keterangan)'),
      ])
      ->orderBy(\DB::raw('COUNT(peserta_pra_pkt.id)'), 'DESC')
      ->get();

    $result = $query->map(function($item) {
      return [
        'nama' => ucwords(strtolower($item->keterangan)),
        'jumlah' => (int) $item->jumlah
      ];
    });

    return $result;
  }

  public function klasifikasiPeserta($kode_skpd = '') {
    $profil = auth()->user()->profil;
    $year = Carbon::now()->subYear(1)->year;

    $klas = \DB::connection(config('database.replica'))
    ->table('peserta_klasifikasi')
    ->select('tahun')
    ->groupBy('tahun')->get();

    if($klas) {
      $klas = $klas->pluck('tahun');
    }

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw('COUNT(profil_peserta.id) as jumlah'),
      'ref_general.nama as klasifikasi',
      'peserta_klasifikasi.tahun',
      'ref_general.code'
    ])
    ->join('peserta_klasifikasi', 'peserta_klasifikasi.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('ref_general', function ($tahapan) {
      $tahapan->on('ref_general.id', '=', 'peserta_klasifikasi.klasifikasi_id')
      ->where('ref_general.jenis_referensi', 99);
    });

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
    ->where('profil_peserta.active', 1)
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('peserta_klasifikasi.tahun', $year)
    ->groupBy([
      'ref_general.code',
      'peserta_klasifikasi.tahun',
      'ref_general.nama'
    ])
    ->orderBy('ref_general.code', 'ASC')
    ->get();

    $klasifikasi = \DB::connection(config('database.replica'))
    ->table('ref_general')
    ->select([
      'id',
      'jenis_referensi',
      'nama',
      'code'
    ])
    ->where('jenis_referensi', 99)
    ->where('active', 1)
    ->get();

    $result = [];
    $data = $klasifikasi->map(function ($data) use ($query) {
      $klas = $query->firstWhere('code', $data->code);
      return [
        'nama' => $data->nama,
        'code' => $data->code,
        'jumlah' => $klas ? (int) $klas->jumlah : 0,
      ];
    });

    $result['tahun'] = $year;
    $result['avail_year'] = $klas;
    $result['detail'] = !$data->isEmpty() ? $data : [];
    return $result;
  }

public function realisasiPeserta($kode_skpd = ''){
  $profil = auth()->user()->profil;
   
    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        'V_CAPAIAN_REALISASI_PESERTA.urutan',
        'V_CAPAIAN_REALISASI_PESERTA.nama',
        \DB::raw('COUNT(V_CAPAIAN_REALISASI_PESERTA.PESERTA_iD) as jumlah')
      ])
      // ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
      ->join('V_CAPAIAN_REALISASI_PESERTA', 'profil_peserta.id', '=', 'V_CAPAIAN_REALISASI_PESERTA.peserta_id')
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
        'V_CAPAIAN_REALISASI_PESERTA.urutan',
        'V_CAPAIAN_REALISASI_PESERTA.nama'
      ])
      ->orderBy('V_CAPAIAN_REALISASI_PESERTA.urutan')
      ->get();
   
    $all_tahapan = \DB::connection(config('database.replica'))
    ->table('ref_tahapan')
    ->select([
      'urutan', 'nama'
    ])
     ->get();
    $result = $all_tahapan->map(function ($data) use ($query) {
      $tahapan = $query->where('urutan', $data->urutan)->first();

      return [
        'urutan' => (int) $data->urutan,
        'nama' => $data->nama,
        'jumlah' => $tahapan ? (int) $tahapan->jumlah : 0
      ];
    });

    return $result;

}

  // public function realisasiPeserta($kode_skpd = '') {
  //   $profil = auth()->user()->profil;
  //   $query = DB::table('V_CAPAIAN_REALISASI_PESERTA')
  //     ->select([
  //       'V_CAPAIAN_REALISASI_PESERTA.urutan',
  //       'V_CAPAIAN_REALISASI_PESERTA.nama',
  //       'V_CAPAIAN_REALISASI_PESERTA.jumlah'
  //     ]);

  //   if (auth()->user()->isPendamping()) {
  //    // $query = $query->join()
  //     $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
  //   }

  //   if (auth()->user()->isKasatpel()) {
  //     $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
  //       ->where('profil_pendamping.kasatpel_id', $profil->id);
  //   }
   
  //   if (!empty($kode_skpd)) {
  //     $skpd_ids = $this->mappingSkpd($kode_skpd);
  //     if (!auth()->user()->isAdminUmkm()) {
  //       $query = $query->whereIn('ref_skpd.id', $skpd_ids);
  //     }
  //   }
  //   $query = $query->get();
   
  //   $all_tahapan = \DB::connection(config('database.replica'))
  //   ->table('ref_tahapan')
  //   ->select([
  //     'urutan', 'nama'
  //   ])
  //    ->get();
  //   //  return $all_tahapan;
  //   //  die();

  //   // $result = $all_tahapan->map(function ($data) use ($query) {
  //   //   $tahapan = $query->where('urutan', $data->urutan)->first();

  //   //   return [
  //   //     'urutan' => (int) $data->urutan,
  //   //     'nama' => $data->nama,
  //   //     'jumlah' => $data->jumlah ? (int) $data->jumlah : 0
  //   //   ];
  //   // });

  //   return $query;
  // }

  public function pendidikanPeserta($kode_skpd = '') {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        'profil_peserta.pendidikan as name',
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

    $result = $query->map(function ($data) use ($pnddkn){
      $res = $pnddkn->firstWhere('name', $data->name);

      return [
        'name' => $res['alias'],
        'order' => $res['urutan'],
        'jumlah' => (int) $data->jumlah
      ];
    });

    return $result->sortBy('order')->values();
  }

  public function genderPeserta($kode_skpd = '') {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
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
    ->groupBy('profil_peserta.jenis_kelamin')
    ->orderBy('jumlah')
    ->get();

    return $query;
  }
  
  public function exportGenderPeserta($kode_skpd = '') {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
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
    ->groupBy('profil_peserta.jenis_kelamin')
    ->orderBy('jumlah')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Jenis Kelamin' => $data->gender,
        'Jumlah' => $data->jumlah,
      ]);
    }

  }

  public function seriesAddressPeserta($kode_skpd, $jenis, $filter='')
  {
    $profil = auth()->user()->profil;
    if ($jenis == 'prop') {
      $lokasi = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.provinsi = "DKI JAKARTA", profil_peserta.kabupaten, "NON DKI")')
      : \DB::raw("CASE WHEN profil_peserta.provinsi = 'DKI JAKARTA' THEN profil_peserta.kabupaten ELSE 'NON DKI' END");
      $sub_lokasi = 'kab';
    }
    if ($jenis == 'kab') {
      $lokasi = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.provinsi = "DKI JAKARTA", profil_peserta.kecamatan, "NON DKI")')
      //: \DB::raw("CASE WHEN profil_peserta.provinsi = "DKI JAKARTA" THEN profil_peserta.kecamatan ELSE 'NON DKI' END");
      : \DB::raw("CASE WHEN profil_peserta.provinsi = 'DKI JAKARTA' THEN profil_peserta.kecamatan ELSE profil_peserta.kabupaten END");
      $sub_lokasi = 'kec';
    }
    if ($jenis == 'kec') {
      $lokasi = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.provinsi = "DKI JAKARTA", profil_peserta.kelurahan, "NON DKI")')
      : \DB::raw("CASE WHEN profil_peserta.provinsi = 'DKI JAKARTA' THEN profil_peserta.kelurahan ELSE 'NON DKI' END");
      $sub_lokasi = 'kel';
    }
    if ($jenis == 'kel') {
      $lokasi = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.provinsi = "DKI JAKARTA", profil_peserta.kelurahan, "NON DKI")')
      : \DB::raw("CASE WHEN profil_peserta.provinsi = 'DKI JAKARTA' THEN profil_peserta.kelurahan ELSE 'NON DKI' END");
      $sub_lokasi = '';
    }

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw("'" . $sub_lokasi . "' as sub_lokasi"),
      \DB::raw($lokasi . " as lokasi"),
      // \DB::raw('profil_peserta.jenis_kelamin as gender'),
      // \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
      // \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
      \DB::raw('count(profil_peserta.id) as jumlah')
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('ref_provinsi', 'ref_provinsi.id', '=', 'profil_peserta.provinsi')
    ->leftJoin('ref_kabupaten', 'ref_kabupaten.id', '=', 'profil_peserta.kabupaten')
    ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'profil_peserta.kecamatan')
    ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'profil_peserta.kelurahan')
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
    ->where('ref_kelompok_sasaran.active', 1);
    if ($jenis == 'prop') {
      $query = $query->groupBy(\DB::raw($lokasi));
    }
    if ($jenis == 'kab') {
      if($filter!="NON DKI")
        {
          $query = $query
          ->where('profil_peserta.ktp_jakarta', "DKI JAKARTA")
          ->where('profil_peserta.kabupaten', $filter)
          ->groupBy(\DB::raw($lokasi));
        }
        else
        {
          $query = $query
          ->where('profil_peserta.ktp_jakarta', "0")
          //->where('profil_peserta.kabupaten', $filter)
          ->groupBy(\DB::raw($lokasi));
        }

    }
    if ($jenis == 'kec') {
      $query = $query->where('profil_peserta.kecamatan', $filter)
      ->groupBy(\DB::raw($lokasi));
    }
    if ($jenis == 'kel') {
      $query = $query->where('profil_peserta.kelurahan', $filter)
      ->groupBy(\DB::raw($lokasi));
    }
    // $query = $query->groupBy([
    //   'profil_peserta.jenis_kelamin',
    //   'ref_kelompok_sasaran.id',
    //   'ref_kelompok_sasaran.nama',
    // ]);

    $query = $query
    ->orderBy('jumlah')
    // dd(getQueries($query));
     ->get();

    $result = $query->map(function ($data) {
      return [
        'sub_lokasi' => $data->sub_lokasi,
        'lokasi' => $data->lokasi,
        // 'gender' => $data->gender,
        // 'kelompok_sasaran_urutan' => (int) $data->kelompok_sasaran_urutan,
        // 'kelompok_sasaran' => $data->kelompok_sasaran,
        'jumlah' => (int) $data->jumlah,
      ];
    });

    return $result;
  }

  public function klasifikasiUmur($kode_skpd)
  {
    $profil = auth()->user()->profil;
    $ageGroup = config('rawquery.dashboard.age_group');

    $subQuery = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw('trunc((sysdate - profil_peserta.tgl_lahir) / 365.25) as age'),
      'profil_peserta.jenis_kelamin as gender'
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $subQuery = $subQuery->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $subQuery = $subQuery->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $subQuery = $subQuery->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    $subQuery = $subQuery
    ->where('profil_peserta.active', 1)
    ->where('ref_kelompok_sasaran.active', 1);

    $sql = str_replace_array('?', $subQuery->getBindings(), $subQuery->toSql());
    $query = \DB::connection(config('database.replica'))
    ->query()
    ->select([
      \DB::raw(clean_and_trim($ageGroup). ' as kelompok_umur'),
      \DB::raw('count(case when gender = 1 then 1 end) as male_n'),
      \DB::raw('trim(to_char(round(ratio_to_report(count(case when gender = 1 then 1 end)) over() * 100, 2), \'990.00\')) male_percent'),
      \DB::raw('count(case when gender = 2 then 1 end) as female_n'),
      \DB::raw('trim(to_char(round(ratio_to_report(count(case when gender = 2 then 1 end)) over() * 100, 2), \'990.00\')) female_percent'),
      \DB::raw('count(1) as jumlah'),
      \DB::raw('trim(to_char(round(ratio_to_report(count(1)) over() * 100, 2), \'990.00\')) as jumlah_percent'),
    ])
    ->from(\DB::raw('(' . $sql . ')'))
    ->groupBy(
      \DB::raw(clean_and_trim($ageGroup))
    )
    ->orderBy('kelompok_umur')
    ->get();

    return $query;
  }

  public function seriesSkpdPeserta($kode_skpd = null, $urutan = null)
  {
    $query = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('ref_skpd.id as sid'),
        \DB::raw('ref_tahapan.urutan as urutan_tahapan'),
        \DB::raw('ref_tahapan.nama as tahapan'),
        \DB::raw('count(DISTINCT profil_peserta.id) as jumlah'),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    $query = $query
      ->where('ref_kelompok_sasaran.active', true)
      ->where('ref_skpd.active', true)
      ->groupBy([
        'ref_skpd.id',
        'ref_tahapan.urutan',
        'ref_tahapan.nama'
      ])
      ->orderBy('jumlah', 'asc')
      ->get();

    $res = $query->map(function($item){
      return [
        'sid' => (int) $item->sid,
        'urutan_tahapan' => (int) $item->urutan_tahapan,
        'tahapan' => $item->tahapan,
        'jumlah' => (int) $item->jumlah,
      ];
    });

    $allskpd = $this->getSkpdActive($kode_skpd);
    $allskpd->each(function ($item) use ($res, &$result) {
      $where = $res->whereIn('sid',  $item['all_ids']);
      $kode_skpd = $item['kode_skpd'];

      $allTahapan = get_all_tahapan();
      $allTahapan->each(function ($tahapan) use ($where, &$result, $kode_skpd, $item) {
        $urutan = $tahapan->urutan;
        $whereTahapan = $where->where('urutan_tahapan', $urutan);
        $result[$kode_skpd][$urutan]['sid'] = $kode_skpd;
        $result[$kode_skpd][$urutan]['skpd'] = $item['skpd'];
        $result[$kode_skpd][$urutan]['urutan_tahapan'] = (int) $urutan;
        $result[$kode_skpd][$urutan]['tahapan'] = $tahapan->nama;
        $result[$kode_skpd][$urutan]['jumlah'] = $whereTahapan->sum('jumlah');
        return $result;
      });
      return $result;
    });
    $result = collect($result);
    return ($result->flatten(1));
  }

  public function statistikKatalog($kode_skpd = '', $request)  {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('katalog_usaha')
    ->select([
      \DB::raw('COUNT(katalog_usaha.id) as total_katalog'),
      \DB::raw('COUNT(CASE WHEN katalog_usaha.published = 1 THEN 1 END) as terverifikasi'),
      \DB::raw('COUNT(CASE WHEN katalog_usaha.published = 0 THEN 1 END) as belum_terverifikasi'),
      \DB::raw('COUNT(CASE WHEN katalog_usaha.published = 2 THEN 1 END) as ditolak'),
    ])
    ->join('profil_peserta', 'profil_peserta.id', '=', 'katalog_usaha.peserta_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id');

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
        $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
      }
    }

    if ($request->has('kategori')) {
      $query = $query->where('katalog_usaha.kategori_pemasaran', 'like', '%'.$request->kategori.'%');
    }
    if ($request->has('status')) {
      $query = $query->where('katalog_usaha.published', $request->status);
    }
    if (auth()->user()->is_super_admin && $request->has('skpd')) {
      $skpd = \DB::table('ref_skpd')->select('kode')->where('id', $request->skpd)->first();
      $skpd_ids = $this->mappingSkpd($skpd->kode);
      $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->first();

    return [
      "total_katalog" => (int) $query->total_katalog,
      "terverifikasi" => (int) $query->terverifikasi,
      "belum_terverifikasi" => (int) $query->belum_terverifikasi,
      "ditolak" => (int) $query->ditolak,
    ];
  }

  public function statistikRekomendasiPeserta($request)  {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw('COUNT(profil_peserta.id) as total_peserta'),
      \DB::raw('COUNT(CASE WHEN users_profil_usaha.id is not null THEN 1 END) as peserta_sudah_punya_usaha'),
      \DB::raw('COUNT(CASE WHEN users_profil_usaha.id is null THEN 1 END) as peserta_tidak_punya_usaha'),
      \DB::raw('COUNT(CASE WHEN users_profil_usaha.verifikasi = 1 THEN 1 END) as peserta_terverifikasi'),
      \DB::raw('COUNT(CASE WHEN users_profil_usaha.id is not null AND users_profil_usaha.verifikasi is null THEN 1 END) as peserta_belum_verifikasi'),
    ])
    ->where('profil_peserta.active', '1')
    ->where('users.profil_type', 'App\Models\ProfilPeserta')
    ->where('ref_kelompok_sasaran.active', 1)
   // ->where('users_reaktivasi.form_reaktivasi', 0)
    ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
    ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftjoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id');
  
    
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query->where('ref_kelompok_sasaran.active', 1)
    ->first();
/*
    $queryRekomendasi = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
      ->select([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'users_profil_usaha.id',
        'users_profil_usaha.user_id',
        \DB::raw('COUNT(CASE WHEN rekomendasi_pelatihan.id is not null THEN 1 END) as sudah_rekomendasi'),
        \DB::raw('COUNT(CASE WHEN rekomendasi_pelatihan.id is null THEN 1 END) as belum_rekomendasi'),
      ])
      ->where('profil_peserta.active', '1')
    ->where('users.profil_type', 'App\Models\ProfilPeserta')
    ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
    ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftjoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')
    ->leftJoin('rekomendasi_pelatihan', 'users.id', '=', 'rekomendasi_pelatihan.user_id');
   */  
    
   $queryRekomendasi = \DB::connection(config('database.replica'))
   ->table('profil_peserta')
     ->select([
       'profil_peserta.nik',
       'profil_peserta.nama',
       'profil_peserta.email',
       'profil_peserta.ponsel',
       'users_profil_usaha.id',
       'users_profil_usaha.user_id',
       \DB::raw('COUNT(CASE WHEN EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS"."ID" ) THEN 1 END) as sudah_rekomendasi'),
       \DB::raw('COUNT(CASE WHEN NOT EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS"."ID" ) THEN 1 END) as belum_rekomendasi'),
     ])
     ->where('profil_peserta.active', '1')
   ->where('users.profil_type', 'App\Models\ProfilPeserta')
   ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
   ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
   ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
   ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
   ->leftjoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
   ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
   ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')
   ->leftJoin('rekomendasi_pelatihan', 'users.id', '=', 'rekomendasi_pelatihan.user_id');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $queryRekomendasi = $queryRekomendasi->whereIn('profil_peserta.skpd_id', $skpd_ids);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $queryRekomendasi = $queryRekomendasi->where('profil_pendamping.kasatpel_id', $profil->id);
    }
   
    $queryRekomendasi = $queryRekomendasi->where('REF_KELOMPOK_SASARAN.ACTIVE', 1)
    ->groupBy([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'users_profil_usaha.id',
      'users_profil_usaha.user_id'
    ])
   //dd(getQueries($queryRekomendasi));
     ->get();

    $sudah_rekomendasi = 0;
    $belum_rekomendasi = 0;
    $queryRekomendasi->map(function($data) use(&$sudah_rekomendasi, &$belum_rekomendasi) {
      $data->sudah_rekomendasi > 0 ? $sudah_rekomendasi++ : null;
      $data->belum_rekomendasi > 0 ? $belum_rekomendasi++ : null;
    });

    $jumlah_belum_rekomendasi = ($query->peserta_tidak_punya_usaha + $query->peserta_terverifikasi) - $sudah_rekomendasi;
  // $jumlah_belum_rekomendasi = $belum_rekomendasi;
    return [
      "total_peserta" => (int) $query->total_peserta,
      "peserta_sudah_punya_usaha" => (int) $query->peserta_sudah_punya_usaha,
      "peserta_tidak_punya_usaha" => (int) $query->peserta_tidak_punya_usaha,
      "peserta_terverifikasi" => (int) $query->peserta_terverifikasi,
      "peserta_belum_verifikasi" => (int) $query->peserta_belum_verifikasi,
      "sudah_rekomendasi" => (int) $sudah_rekomendasi,
      "belum_rekomendasi" => (int) $jumlah_belum_rekomendasi,
    ];
  }

  public function statistikReaktivasi($kode_skpd = '', $request)  {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw('COUNT(profil_peserta.id) as total_peserta'),
      \DB::raw('COUNT(CASE WHEN users_profil_usaha.id is not null THEN 1 END) as peserta_sudah_punya_usaha'),
      \DB::raw('COUNT(CASE WHEN users_profil_usaha.id is null THEN 1 END) as peserta_tidak_punya_usaha'),
      \DB::raw('COUNT(CASE WHEN users_profil_usaha.verifikasi = 1 THEN 1 END) as peserta_terverifikasi'),
      \DB::raw('COUNT(CASE WHEN users_profil_usaha.id is not null AND users_profil_usaha.verifikasi is null THEN 1 END) as peserta_belum_verifikasi'),
    ])
    ->where('profil_peserta.active', '1')
    ->where('users.profil_type', 'App\Models\ProfilPeserta')
    ->where('ref_kelompok_sasaran.active', 1)
   // ->where('users_reaktivasi.form_reaktivasi', 0)
    ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
    ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftjoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id');
    $query = $query->where('users_reaktivasi.aktivasi_whatsapp',1);
    
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query->where('ref_kelompok_sasaran.active', 1)
    ->first();

    $queryRekomendasi = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
      ->select([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'users_profil_usaha.id',
        'users_profil_usaha.user_id',
        \DB::raw('COUNT(CASE WHEN rekomendasi_pelatihan.id is not null THEN 1 END) as sudah_rekomendasi'),
        \DB::raw('COUNT(CASE WHEN rekomendasi_pelatihan.id is null THEN 1 END) as belum_rekomendasi'),
      ])
      ->where('profil_peserta.active', '1')
    ->where('users.profil_type', 'App\Models\ProfilPeserta')
    ->where('users_reaktivasi.aktivasi_whatsapp', 1)
    ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
    ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftjoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')
    ->leftJoin('rekomendasi_pelatihan', 'users.id', '=', 'rekomendasi_pelatihan.user_id');
     


    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $queryRekomendasi = $queryRekomendasi->whereIn('profil_peserta.skpd_id', $skpd_ids);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $queryRekomendasi = $queryRekomendasi->where('profil_pendamping.kasatpel_id', $profil->id);
    }
   
    $queryRekomendasi = $queryRekomendasi->where('REF_KELOMPOK_SASARAN.ACTIVE', 1)
    ->groupBy([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'users_profil_usaha.id',
      'users_profil_usaha.user_id'
    ])
     ->get();

    $sudah_rekomendasi = 0;
    $belum_rekomendasi = 0;
    $queryRekomendasi->map(function($data) use(&$sudah_rekomendasi, &$belum_rekomendasi) {
      $data->sudah_rekomendasi > 0 ? $sudah_rekomendasi++ : null;
      $data->belum_rekomendasi > 0 ? $belum_rekomendasi++ : null;
    });

    $jumlah_belum_rekomendasi = ($query->peserta_tidak_punya_usaha + $query->peserta_terverifikasi) - $sudah_rekomendasi;

    return [
      "total_peserta" => (int) $query->total_peserta,
      "peserta_sudah_punya_usaha" => (int) $query->peserta_sudah_punya_usaha,
      "peserta_tidak_punya_usaha" => (int) $query->peserta_tidak_punya_usaha,
      "peserta_terverifikasi" => (int) $query->peserta_terverifikasi,
      "peserta_belum_verifikasi" => (int) $query->peserta_belum_verifikasi,
      "sudah_rekomendasi" => (int) $sudah_rekomendasi,
      "belum_rekomendasi" => (int) $jumlah_belum_rekomendasi,
    ];
  }

  
  public function exportVerifikasi($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $peserta_profil_usaha = \DB::table('peserta_profil_usaha')
    ->select([
      'peserta_profil_usaha.id',
      'peserta_profil_usaha.peserta_id AS peserta_id',
      'peserta_profil_usaha.nama_usaha AS nama_usaha',
      'peserta_profil_usaha.alamat_usaha AS alamat_usaha',
      'peserta_profil_usaha.operasional_usaha AS operasional_usaha',
      'ref_kelurahan.nama AS kelurahan_usaha',
      'peserta_profil_usaha.alamat_rumah AS alamat_usaha_dirumah',
    ])
    ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'peserta_profil_usaha.kelurahan_id')
    ->groupBy([
      'peserta_profil_usaha.id',
      'peserta_profil_usaha.peserta_id',
      'peserta_profil_usaha.nama_usaha',
      'peserta_profil_usaha.alamat_usaha',
      'peserta_profil_usaha.operasional_usaha',
      'ref_kelurahan.nama',
      'peserta_profil_usaha.alamat_rumah'
    ]);

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.alamat',
        'profil_peserta.no_rt',
        'profil_peserta.no_rw',
        'profil_peserta.kelurahan',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        'profil_peserta.pendidikan',
        'profil_peserta.is_verified',
        'profil_peserta.is_have_usaha',
        'profil_peserta.active',
        'profil_pendamping.nama as pendamping',
        'profil_kasatpel.nama as kasatpel',
        'ref_skpd.nama as skpd',
        'peserta_kelompok_sasaran.periode',
        'ref_kelompok_sasaran.nama as kelompok_sasaran',
        'peserta_profil_usaha.nama_usaha AS nama_usaha',
        'peserta_profil_usaha.alamat_usaha_dirumah AS alamat_usaha_dirumah',
        'peserta_profil_usaha.alamat_usaha AS alamat_usaha',
        'peserta_profil_usaha.kelurahan_usaha AS kelurahan_usaha',
        'peserta_profil_usaha.operasional_usaha AS operasional_usaha',
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoinSub($peserta_profil_usaha, 'peserta_profil_usaha', function ($join) {
        $join->on('peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->where('ref_kelompok_sasaran.active', 1)
      ->orderBy('profil_peserta.id')
      ->get();

    foreach ($query as $data) {
      if ($data->is_verified == 1) $is_verified = "Diajukan";
      if ($data->is_verified == 2) $is_verified = "Terverifikasi";
      if ($data->is_verified == 0) $is_verified = "Ditolak";
      if ($data->is_verified == null) $is_verified = "Belum Terverifikasi";


      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Aktif' => $data->active == 1 ? 'YA' : 'TIDAK',
        'Pendamping' => $data->pendamping,
        'Terverifikasi' => $is_verified,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Periode Terdaftar' => $data->periode,
        'Profil Usaha' => $data->is_have_usaha == '0' ? 'BELUM PUNYA USAHA' : ($data->is_have_usaha == '1' ? 'PUNYA USAHA' : 'BELUM INPUT'),
        'Nama Usaha' => $data->nama_usaha,
        'Alamat Usaha' => $data->alamat_usaha_dirumah == 1 ? preg_replace("/\r|\n/", "", $data->alamat) : preg_replace("/\r|\n/", "", $data->alamat_usaha),
        'Kelurahan Usaha' => $data->alamat_usaha_dirumah == 1 ? $data->kelurahan : $data->kelurahan_usaha,
        'Status Operasional' => $data->operasional_usaha == 1 ? 'YA' : 'TIDAK',
      ]);
    }
  }
}
