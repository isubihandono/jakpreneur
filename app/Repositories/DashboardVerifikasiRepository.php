<?php

namespace App\Repositories;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Backend\BackendController;

class DashboardVerifikasiRepository extends BackendController
{
  public function statistikTotalPeserta($kode_skpd = '') {
    $profil = auth()->user()->profil;

    $query = DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      DB::raw('COUNT(profil_peserta.id) as total_peserta'),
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
    ->where('profil_peserta.active', 1)
    ->first();

    return [
      "total_peserta" => (int) $query->total_peserta,
    ];
  }

  public function statistikPeserta($kode_skpd = '') {
    $profil = auth()->user()->profil;

    $last_ppu = DB::table('peserta_profil_usaha')
    ->select([
      DB::raw('COUNT(peserta_profil_usaha.id) as max_id'),
      'peserta_profil_usaha.peserta_id',
      'peserta_profil_usaha.operasional_usaha'
    ])->groupBy('peserta_profil_usaha.peserta_id', 'peserta_profil_usaha.operasional_usaha');

    $query = DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      // DB::raw('COUNT(profil_peserta.id) as total_peserta'),
      DB::raw('COUNT(CASE WHEN profil_peserta.is_have_usaha = 0 THEN 1 END) as belum_punya'),
      DB::raw('COUNT(CASE WHEN peserta_profil_usaha.operasional_usaha = 1 THEN 0 END) as beroperasi'),
      DB::raw('COUNT(CASE WHEN peserta_profil_usaha.operasional_usaha = 0 THEN 1 END) as tidak_beroperasi'),
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    // ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
    ->leftJoinSub($last_ppu, 'peserta_profil_usaha', function ($join) {
      $join->on('peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id');
    })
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
    ->where('profil_peserta.active', 1)
    ->where('profil_peserta.is_verified', 2)
    ->first();

    return [
      // "total_peserta" => (int) $query->total_peserta,
      "belum_punya" => (int) $query->belum_punya,
      "beroperasi" => (int) $query->beroperasi,
      "tidak_beroperasi" => (int) $query->tidak_beroperasi,
    ];
  }

  public function seriesPesertaVerifikasi($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      // DB::raw("(CASE WHEN profil_peserta.is_verified = 1 THEN 'Terverifikasi' ELSE 'Belum Terverifikasi' END) as status"),
      'profil_peserta.is_verified as status',
      DB::raw('COUNT(DISTINCT profil_peserta.id) as jumlah')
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
    ->where('profil_peserta.active', 1)
    ->groupBy('profil_peserta.is_verified')
    ->orderBy('jumlah')->get();

    $output = $query->map(function ($data) {
      if ($data->status == 1) $status = "Diajukan";
      if ($data->status == 2) $status = "Terverifikasi";
      if ($data->status == 0) $status = "Ditolak";
      if ($data->status == null) $status = "Belum Terverifikasi";

      return [
        'status' => $status,
        'jumlah' => $data->jumlah,
      ];
    });

    return $output;
  }

  public function duplicatePhone($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.ponsel as label',
      DB::raw('COUNT(profil_peserta.id) as jumlah')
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
    ->where('profil_peserta.active', 1)
    ->groupBy('profil_peserta.ponsel')
    ->having(DB::raw('count(profil_peserta.id)'), '>', 1)
    ->orderBy(DB::raw('count(profil_peserta.id)'), 'DESC')
    ->get();

    return $query;
  }

  public function duplicateEmail($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $query = DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.email as label',
      DB::raw('COUNT(profil_peserta.id) as jumlah')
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
    ->where('profil_peserta.active', 1)
    ->groupBy('profil_peserta.email')
    ->having(DB::raw('count(profil_peserta.id)'), '>', 1)
    ->orderBy(DB::raw('count(profil_peserta.id)'), 'DESC')
    ->get();

    return $query;
  }

  public function exportPesertaVerify($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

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
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      // ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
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
      ]);
    }
  }

  public function exportPesertaProfilUsaha($kode_skpd = '')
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
      // ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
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
