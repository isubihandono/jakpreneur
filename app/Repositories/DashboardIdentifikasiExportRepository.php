<?php

namespace App\Repositories;

use App\Http\Controllers\Backend\BackendController;


class DashboardIdentifikasiExportRepository extends BackendController
{
  // export by pendidikan
  public function exportByPendidikan($request, $kode_skpd = null, $id = null)
  {
    $query = \DB::connection(config('database.replica'))
      ->table('peserta_identifikasi')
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
      ])
      ->join('profil_peserta', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy([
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
      ])->get();


    foreach ($query as $data) {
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
      ]);
    }
  }

  // export by tahun bergabung
  public function exportByTahunBergabung($request, $kode_skpd = null, $id = null)
  {
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'peserta_kelompok_sasaran.periode'
    ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        'peserta_kelompok_sasaran.periode'
      ])->get();


    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Tahun Bergabung' => $data->periode,
      ]);
    }
  }

  // export by jenis usaha
  public function exportByJenisUsaha($request, $kode_skpd = null, $id = null)
  {
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'peserta_profil_usaha.nama_usaha',
      'ref_jenis_usaha.nama as jenis_usaha'
    ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.profil_usaha_id', '=', 'peserta_profil_usaha.id')
      ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_profil_usaha.jenis_usaha');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        'peserta_profil_usaha.nama_usaha',
        'ref_jenis_usaha.nama',
      ])
      ->get();


    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Nama Usaha' => $data->nama_usaha,
        'Jenis Usaha' => $data->jenis_usaha,
      ]);
    }
  }

  // export by status usaha
  public function exportByStatusUsaha($request, $kode_skpd = null, $id = null)
  {
    $punya_usaha = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        \DB::raw("CASE WHEN peserta_identifikasi.profil_usaha_id is not null THEN 'Punya Usaha' END as status"),
      ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $punya_usaha = $punya_usaha->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $punya_usaha = $punya_usaha->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $id);
    }

    if (auth()->user()->isPendamping()) {
      $punya_usaha = $punya_usaha->where("peserta_identifikasi.pendamping_id", $id);
    }

    $punya_usaha = $punya_usaha
      ->whereNotNull('peserta_identifikasi.profil_usaha_id')
      ->groupBy([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        \DB::raw("CASE WHEN peserta_identifikasi.profil_usaha_id is not null THEN 'Punya Usaha' END"),
      ])
      ->get();

    $tidak_punya_usaha = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        \DB::raw("CASE WHEN peserta_identifikasi.profil_usaha_id is null THEN 'Tidak Punya Usaha' END as status"),
      ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $tidak_punya_usaha = $tidak_punya_usaha->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()->isPendamping()) {
      $tidak_punya_usaha = $tidak_punya_usaha->where("peserta_identifikasi.pendamping_id", $id);
    }

    if (auth()->user()->isKasatpel()) {
      $tidak_punya_usaha = $tidak_punya_usaha->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $id);
    }

    $tidak_punya_usaha = $tidak_punya_usaha
      ->whereNull('peserta_identifikasi.profil_usaha_id')
      ->groupBy([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        \DB::raw("CASE WHEN peserta_identifikasi.profil_usaha_id is null THEN 'Tidak Punya Usaha' END"),
      ])
      ->get();

    $query = $punya_usaha->merge($tidak_punya_usaha);


    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Status Usaha Peserta' => $data->status,
      ]);
    }

  }

  // export by ps jk
  public function exportByPsJk($request, $kode_skpd = null, $id = null)
  {
    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select(
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        'peserta_identifikasi.jk_pangsa_pasar as jk'
      )
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        'peserta_identifikasi.jk_pangsa_pasar'
      ])
      ->get();


    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pangsa Pasar Berdasarkan Jenis Kelamin' => $data->jk,
      ]);
    }

  }

  // export by ps usia
  public function exportByPsUsia($request, $kode_skpd = null, $id = null)
  {
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select(
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'peserta_identifikasi.usia_pangsa_pasar as usia'
    )
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('peserta_identifikasi', 'peserta_identifikasi.peserta_id', '=', 'profil_peserta.id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_identifikasi.pendamping_id', $id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_identifikasi.pendamping_id')
      ->where('profil_pendamping.kasatpel_id', $id);
    }

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query
      ->groupBy([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        'peserta_identifikasi.usia_pangsa_pasar'
      ])
      ->get();

    foreach ($query as $data) {
      if ($data->usia == "semua_usia") {
        $usia = "Semua Usia";
      } else if ($data->usia == "dewasa") {
        $usia = "Dewasa";
      } else if ($data->usia == "anak_anak") {
        $usia = "Anak - Anak";
      }

      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pangsa Pasar Berdasarkan Usia' => $usia,
      ]);
    }

  }
}
