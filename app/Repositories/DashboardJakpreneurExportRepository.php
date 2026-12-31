<?php


namespace App\Repositories;

use Carbon\Carbon;
use Hashids\Hashids;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Http\Controllers\Backend\BackendController;
use App\Models\QrisTransaction;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Models\Skpd;

/**
 * Class EloquentPesertaPraPktRepository.
 */
class DashboardJakpreneurExportRepository extends BackendController
{
  public function exportPesertaStatistik($kode_skpd = '') {
    $profil = auth()->user()->profil;

    $history = \DB::connection(config('database.replica'))
    ->table('peserta_aktif_history')
    ->select([
      'peserta_aktif_history.id',
      'peserta_aktif_history.peserta_id',
      'peserta_aktif_history.kategori_id'
    ])
    ->whereRaw('peserta_aktif_history.created_at = (select max(pah.created_at) from peserta_aktif_history pah where pah.peserta_id = peserta_aktif_history.peserta_id)');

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
      'profil_peserta.created_at as tgl_daftar',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      \DB::raw("(CASE WHEN profil_peserta.active = 1 THEN 'Aktif' ELSE 'Non Aktif' END) as status"),
      'ref_general.nama as status_detail'
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->leftJoinSub($history, 'history', function ($join) {
      $join->on('history.peserta_id', '=', 'profil_peserta.id');
    })
    ->leftJoin('ref_general', 'ref_general.id', '=', 'history.kategori_id');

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
    ->get();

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
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Daftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Status' => $data->status,
        'Detail Status' => $data->status_detail
      ]);
    }
  }

  public function exportPesertaPraPktStatistik($kode_skpd = '')
  {
    $query = \DB::connection(config('database.replica'))
    ->table('peserta_pra_pkt')
    ->select([
      'peserta_pra_pkt.id',
      'peserta_pra_pkt.nama',
      'peserta_pra_pkt.nik',
      'peserta_pra_pkt.alamat_ktp',
      'peserta_pra_pkt.no_rt',
      'peserta_pra_pkt.no_rw',
      'peserta_pra_pkt.nama_kel',
      'peserta_pra_pkt.nama_kec',
      'peserta_pra_pkt.nama_kab',
      'peserta_pra_pkt.ponsel',
      'peserta_pra_pkt.email',
      'peserta_pra_pkt.is_have_usaha',
      'peserta_pra_pkt.created_at AS tgl_daftar',
      'peserta_pra_pkt.keterangan',
      'ref_skpd.nama AS skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      \DB::raw("(CASE WHEN peserta_pra_pkt.is_active = 1 THEN 'Aktif' ELSE 'Non Aktif' END) as status"),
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
      ->where('peserta_pra_pkt.is_active', 1)
      ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Alamat' => $data->alamat_ktp,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->nama_kel,
        'Kecamatan' => $data->nama_kec,
        'Kabupaten' => $data->nama_kab,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Daftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Status' => $data->status,
        'Keterangan' => $data->keterangan,
      ]);
    }
  }

  public function exportPesertaSelisihStatistik($kode_skpd = '')
  {
    $query = \DB::connection(config('database.replica'))
    ->table('peserta_pra_pkt')
    ->select([
      'peserta_pra_pkt.nama',
      'profil_peserta.nik',
      'profil_peserta.alamat',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'profil_peserta.is_have_usaha',
      'profil_peserta.created_at AS tgl_daftar',
      'ref_skpd.nama AS skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      \DB::raw('TO_CHAR(peserta_pra_pkt.keterangan) as keterangan'),
      \DB::raw("(CASE WHEN peserta_pra_pkt.is_active = 1 THEN 'Aktif' ELSE 'Non Aktif' END) as status"),
    ])
    ->join('profil_peserta', 'profil_peserta.nik', '=', 'peserta_pra_pkt.nik')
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
    ->where(\DB::raw('TO_CHAR(peserta_pra_pkt.keterangan)'), 'SUDAH REGISTRASI ULANG')
    ->whereNotIn('profil_peserta.id', function ($q) {
      $q->select('peserta_id')->from('peserta_kelompok_sasaran');
    })
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Ponsel Terdaftar' => $data->ponsel,
        'Email Terdaftar' => $data->email,
        'SKPD 2018' => $data->skpd,
        'Kelompok Sasaran 2018' => $data->kelompok_sasaran,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Tanggal Daftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Keterangan' => $data->keterangan,
        'Status' => $data->status,
      ]);
    }
  }

  public function exportPesertaKlasifikasi($kode_skpd = '')
  {
    $profil = auth()->user()->profil;
    $year = Carbon::now()->subYear(1)->year;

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
      'profil_peserta.created_at as tgl_daftar',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      \DB::raw("(CASE WHEN profil_peserta.active = 1 THEN 'Aktif' ELSE 'Non Aktif' END) as status"),
      'ref_general.nama as klasifikasi',
      'peserta_klasifikasi.omset',
      'peserta_klasifikasi.aset',
      'peserta_klasifikasi.tahun as klasifikasi_tahun'
    ])
    ->join('peserta_klasifikasi', 'peserta_klasifikasi.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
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
    ->where('peserta_klasifikasi.tahun', $year)
    ->get();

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
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Daftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Status' => $data->status,
        'Klasifikasi' => $data->klasifikasi,
        'Omset' => $data->omset,
        'Aset' => $data->aset,
        'Tahun Klasifikasi' => $data->klasifikasi_tahun,
      ]);
    }
  }

  public function exportPesertaPendaftaran(Request $request, $kode_skpd = '') {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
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
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode'
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_tahapan', function ($tahapan) {
      $tahapan->on('peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
      ->where('peserta_tahapan.tahapan_id', 1);
    })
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
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        // $where = $key == 0 ? 'where' : 'orWhere';
        // $q->$where('peserta_kelompok_sasaran.periode', $value);
        $where = $key == 0 ? 'whereYear' : 'orWhereYear';
        $q->$where('peserta_kelompok_sasaran.created_at', $value);
      }
    })
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => $data->tgl_daftar,
        'Periode Terdaftar' => $data->periode,
      ]);
    }
  }

  public function exportPesertaBelumSet(Request $request, $kode_skpd = '') {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.tgl_lahir',
      'profil_peserta.kk',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'profil_peserta.alamat',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'profil_peserta.pendidikan',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'peserta_kelompok_sasaran.pendamping_id as status'
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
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
    ->whereNull('peserta_kelompok_sasaran.pendamping_id')
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where('peserta_kelompok_sasaran.periode', $value);
      }
    })
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Status Pendamping' => $data->status ?? 'BELUM',
      ]);
    }
  }

  public function exportPesertaPelatihanAPBD(Request $request, $kode_skpd = '') {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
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
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'skpd_penyelenggara.nama as nama_skpd_penyelenggara',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'peserta_pelatihan.status',
      'ref_pelatihan.nama as nama_pelatihan',
      'ref_pelatihan_angkatan.nama as angkatan',
      'ref_pelatihan_angkatan.mulai as tgl_mulai',
      'ref_pelatihan_angkatan.selesai as tgl_selesai'
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('ref_skpd as skpd_penyelenggara',\DB::raw( 'skpd_penyelenggara.id'), '=', 'REF_PELATIHAN.skpd_id');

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
    ->where('ref_kelompok_sasaran.active', 1);

    if($params['tahun']!='all'){
      $query = $query
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
         //  $q->$where('peserta_pelatihan.created_at', $value);
           $q->$where('REF_PELATIHAN_ANGKATAN.MULAI', $value);
        }
      });
    }

    $query = $query
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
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
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Status Kehadiran' => strtoupper($data->status),
        'Nama Pelatihan' => $data->nama_pelatihan,
        'SKPD Penyelenggara' => $data->nama_skpd_penyelenggara,
        'Angkatan Pelatihan' => $data->angkatan,
        'Tanggal Mulai' =>  Carbon::parse($data->tgl_mulai)->format('d-m-Y'),
        'Tanggal Selesai' => Carbon::parse($data->tgl_selesai)->format('d-m-Y'),
      ]);
    }
  }

  public function exportPesertaPelatihanKolaborasi(Request $request, $kode_skpd = '') {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));

    $years = collect(explode(',', $params['tahun']));



    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.tgl_lahir',
      'profil_peserta.no_rt',
      'profil_peserta.kk',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'profil_peserta.pendidikan',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'skpd_penyelenggara.nama as nama_skpd_penyelenggara',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'ref_pelatihan_kolaborator.tanggal_pelatihan as tgl_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai as tgl_pelatihan_selesai',
      'peserta_kelompok_sasaran.periode',
      'peserta_pelatihan_kolaborasi.status_absensi',
      'ref_pelatihan_kolaborator.nama_pelatihan'
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_skpd as skpd_penyelenggara',\DB::raw( 'skpd_penyelenggara.id'), '=', 'ref_pelatihan_kolaborator.skpd_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
  //  dd(getQueries($query));
      // dd($query->toSql(), $query->getBindings());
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

    $query = $query->where('ref_kelompok_sasaran.active', 1);

    if($params['tahun']!='all'){
      $query = $query->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('peserta_pelatihan_kolaborasi.created_at', $value);
        }
      });
   }

   //dd(getQueries($query));

  $query = $query->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Tanggal Lahir' => $data->tgl_lahir,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Tanggal Pelatihan' => Carbon::parse($data->tgl_pelatihan)->format('d-m-Y'),
        'Tanggal Pelatihan Selesai' => Carbon::parse($data->tgl_pelatihan_selesai)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Status Kehadiran' => strtoupper($data->status_absensi),
        'Nama Pelatihan' => $data->nama_pelatihan,
        'SKPD Penyelenggara' => $data->nama_skpd_penyelenggara,
      ]);
    }
  }

  public function exportPesertaPelatihanWuib(Request $request, $kode_skpd = '') {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));

    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');
    $profil = auth()->user()->profil;
    
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.tgl_lahir',
      'profil_peserta.no_rt',
      'profil_peserta.kk',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'profil_peserta.pendidikan',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'skpd_penyelenggara.nama as nama_skpd_penyelenggara',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'REF_PELATIHAN_WUIB.NAMA_PELATIHAN',
      'REF_PELATIHAN_WUIB_ANGKATAN.NAMA as nama_angkatan',
      'REF_PELATIHAN_WUIB_ANGKATAN.TANGGAL_MULAI_PELATIHAN as TGL_PELATIHAN',
      'REF_PELATIHAN_WUIB_ANGKATAN.TANGGAL_SELESAI_PELATIHAN as TGL_PELATIHAN_SELESAI',
      \DB::raw("(CASE WHEN PESERTA_PELATIHAN_WUIB.IS_ABSEN = 9 THEN 'Selesai' ELSE 'On Proses' END) as status_absensi"),
      'peserta_kelompok_sasaran.periode'
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('PESERTA_PELATIHAN_WUIB','PESERTA_PELATIHAN_WUIB.NIK','=','profil_peserta.nik')
    ->join('REF_PELATIHAN_WUIB_ANGKATAN','REF_PELATIHAN_WUIB_ANGKATAN.ID','=','PESERTA_PELATIHAN_WUIB.PELATIHAN_WUIB_ANGKATAN_ID')
    ->join('REF_PELATIHAN_WUIB','REF_PELATIHAN_WUIB.ID','=','REF_PELATIHAN_WUIB_ANGKATAN.PELATIHAN_WUIB_ID')
    //  ->join('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.peserta_id', '=', 'profil_peserta.id')
  //  ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_skpd as skpd_penyelenggara',\DB::raw( 'skpd_penyelenggara.kode'), '=', 'REF_PELATIHAN_WUIB.NAMA_PENYELENGGARA')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
  //  dd(getQueries($query));
      // dd($query->toSql(), $query->getBindings());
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

    $query = $query->where('ref_kelompok_sasaran.active', 1);

    if($params['tahun']!='all'){
      $query = $query->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('peserta_pelatihan_wuib.created_at', $value);
        }
      });
    }

    $query = $query->groupBy(
      'PROFIL_PESERTA.NIK',
      'PROFIL_PESERTA.NAMA',
      'PROFIL_PESERTA.ALAMAT',
      'PROFIL_PESERTA.TGL_LAHIR',
      'PROFIL_PESERTA.NO_RT',
      'PROFIL_PESERTA.KK',
      'profil_peserta.jenis_kelamin',
      'PROFIL_PESERTA.STATUS_KELUARGA',
      'PROFIL_PESERTA.NO_RT',
      'PROFIL_PESERTA.NO_RW',
      'PROFIL_PESERTA.KELURAHAN',
      'PROFIL_PESERTA.KECAMATAN',
      'PROFIL_PESERTA.KABUPATEN',
      'PROFIL_PESERTA.PONSEL',
      'PROFIL_PESERTA.EMAIL',
      'PROFIL_PESERTA.PENDIDIKAN',
      'PROFIL_PENDAMPING.NAMA',
      'PROFIL_KASATPEL.NAMA',
      'REF_SKPD.NAMA',
      'SKPD_PENYELENGGARA.NAMA',
      'REF_KELOMPOK_SASARAN.NAMA',
      'PESERTA_KELOMPOK_SASARAN.CREATED_AT',
      'REF_PELATIHAN_WUIB.NAMA_PELATIHAN',
      'REF_PELATIHAN_WUIB_ANGKATAN.NAMA',
      'REF_PELATIHAN_WUIB_ANGKATAN.TANGGAL_MULAI_PELATIHAN',
      'REF_PELATIHAN_WUIB_ANGKATAN.TANGGAL_SELESAI_PELATIHAN',
      'PESERTA_PELATIHAN_WUIB.IS_ABSEN',
      'PESERTA_KELOMPOK_SASARAN.PERIODE'
    );

    $query = $query->orderBy('profil_peserta.NIK')
    ->get();
    
    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Tanggal Lahir' => $data->tgl_lahir,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Tanggal Pelatihan' => Carbon::parse($data->tgl_pelatihan)->format('d-m-Y'),
        'Tanggal Pelatihan Selesai' => Carbon::parse($data->tgl_pelatihan_selesai)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Status Kehadiran' => strtoupper($data->status_absensi),
        'Nama Pelatihan' => $data->nama_pelatihan,
        'Nama Angkatan' => $data->nama_angkatan,
        'SKPD Penyelenggara' => $data->nama_skpd_penyelenggara,
      ]);
    }


  }

  public function exportPesertaPelatihanDilaksanakan(Request $request, $kode_skpd = '') {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));

    if($params['tahun']!='all')
      $years = collect(explode(',', $params['tahun']));
    else
      $years = 'all';

    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');
    // $profil = auth()->user()->profil;

    $apbd = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_angkatan')
    ->select([
      \DB::raw("CONCAT( REF_PELATIHAN.NAMA, CONCAT(CONCAT( ' (', REF_PELATIHAN_ANGKATAN.NAMA ), ')') ) AS NAMA"),
      'ref_pelatihan_angkatan.mulai',
      'ref_pelatihan_angkatan.selesai',
      \DB::raw("TO_CHAR(REF_PELATIHAN_ANGKATAN.MULAI, 'YYYY') as tahun"),
      \DB::raw("'APBD' as jenis"),
      'ref_skpd.nama as skpd'
    ])
    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $apbd = $apbd->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if($years!='all'){
      $apbd = $apbd
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('ref_pelatihan_angkatan.mulai', $value);
        }
      });
    }
    $apbd = $apbd
    ->orderBy(\DB::raw("TO_CHAR(REF_PELATIHAN_ANGKATAN.MULAI, 'YYYY')"))
    ->get();

    $kolaborasi = \DB::connection(config('database.replica'))
    ->table('ref_pelatihan_kolaborator')
    ->select([
      'ref_pelatihan_kolaborator.nama_pelatihan as nama',
      'ref_pelatihan_kolaborator.tanggal_pelatihan as mulai',
      'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai as selesai',
      \DB::raw("TO_CHAR(REF_PELATIHAN_KOLABORATOR.TANGGAL_PELATIHAN, 'YYYY') as tahun"),
      \DB::raw("'Kolaborasi' as jenis"),
      'ref_skpd.nama as skpd'
    ])
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $kolaborasi = $kolaborasi->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if($years!='all'){
    $kolaborasi = $kolaborasi
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'whereYear' : 'orWhereYear';
        $q->$where('ref_pelatihan_kolaborator.tanggal_pelatihan', $value);
      }
    });
  }
    $kolaborasi = $kolaborasi
    ->orderBy(\DB::raw("TO_CHAR(REF_PELATIHAN_KOLABORATOR.TANGGAL_PELATIHAN, 'YYYY')"))
    ->get();
    $query = $apbd->merge($kolaborasi);

    foreach ($query as $data) {
      yield collect([
        'Nama Pelatihan' => $data->nama,
        'Jenis Pelatihan' => $data->jenis,
        'Tahun' => $data->tahun,
        'Mulai' => $data->mulai,
        'Selesai' => $data->selesai,
        'SKPD' => $data->skpd,
      ]);
    }
  }


  public function exportPesertaPendampingan(Request $request, $kode_skpd = '')
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'profil_peserta.alamat',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'profil_peserta.pendidikan',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'pendampingan_requests.status',
      'pendampingan_jenis.nama as jenis_pendampingan',
      'pendampingan_requests.deskripsi as deskripsi_request',
      'pendamping_response.nama as pendamping_response',
      'pendampingan_responses.deskripsi as deskripsi_response',
      'pendampingan_responses.rating',
      'pendampingan_responses.saran',
      'pendampingan_requests.created_at as pengajuan_pendampingan',
      'pendampingan_responses.created_at as tanggal_tl',
      \DB::raw("CASE WHEN PENDAMPINGAN_REQUESTS.STATUS = 'selesai' THEN PENDAMPINGAN_REQUESTS.UPDATED_AT ELSE null END as tanggal_selesai")
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('pendampingan_requests', 'pendampingan_requests.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('pendampingan_responses', 'pendampingan_responses.pendampingan_id', '=', 'pendampingan_requests.id')
    ->leftJoin('profil_pendamping as pendamping_response', 'pendamping_response.id', '=', 'pendampingan_responses.pendamping_id')
    ->join('pendampingan_jenis', 'pendampingan_jenis.id', '=', 'pendampingan_requests.pendampingan_jenis_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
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
    ->where('ref_kelompok_sasaran.active', 1);

    if($params['tahun']!='all'){
      $query = $query
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('pendampingan_requests.created_at', $value);
        }
      });
    }
    $query = $query
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Status' => strtoupper($data->status),
        'Jenis Pendampingan' => strtoupper($data->jenis_pendampingan),
        'Deskripsi Pendampingan' => preg_replace("/\r|\n/", "", $data->deskripsi_request),
        'Pendamping Penindaklanjut' => $data->pendamping_response,
        'Deskripsi TL Pendamping' => preg_replace("/\r|\n/", "", $data->deskripsi_response),
        'Rating TL' => $data->rating,
        'Saran Peserta' => preg_replace("/\r|\n/", "", $data->saran),
        'Pengajuan Pendampingan' => Carbon::parse($data->pengajuan_pendampingan)->format('d-m-Y'),
        'Tanggal TL' => Carbon::parse($data->tanggal_tl)->format('d-m-Y'),
        'Tanggal Selesai' => $data->tanggal_selesai ? Carbon::parse($data->tanggal_selesai)->format('d-m-Y') : '-',
      ]);
    }
  }



  public function exportByJenisPerijinan(Request $request, $kode_skpd = '')
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $perizinan = collect(explode(',', $params['perizinan']));


    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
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
      'profil_peserta.is_have_usaha',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'peserta_perizinan.nomor as nomor_usaha',
      'peserta_perizinan.nama_usaha',
      'peserta_perizinan.alamat_usaha',
      'ref_jenis_perizinan.nama as jenis_perizinan',
      'peserta_perizinan.tanggal_sk',
      'peserta_perizinan.created_at as tgl_realisasi_perizinan',
    ])
 //   ->join('ptsp_perizinan_nib', 'ptsp_perizinan_nib.nik', '=', 'profil_peserta.nik')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_jenis_perizinan', 'ref_jenis_perizinan.id', '=', 'peserta_perizinan.jenis_perizinan_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->where('ref_kelompok_sasaran.active', 1);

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

    if ($params['perizinan'] != 'all') {
      $query = $query->where('peserta_perizinan.jenis_perizinan_id', $perizinan);
    }

    $query = $query
    ->orderBy('profil_peserta.id')
  // dd(getQueries($query));
  ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Memiliki Usaha' => $data->is_have_usaha,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Nomor Usaha' => preg_replace("/\r|\n/", "", $data->nomor_usaha),
        'Nama Usaha' => preg_replace("/\r|\n/", "", $data->nama_usaha),
        'Alamat Usaha' => preg_replace("/\r|\n/", "", $data->alamat_usaha),
        'Jenis Perizinan' => $data->jenis_perizinan,
        'Tanggal SK Perizinan' => $data->tanggal_sk ? Carbon::parse($data->tanggal_sk)->format('d-m-Y') : '-',
        'Tanggal Realisasi Perizinan' => Carbon::parse($data->tgl_realisasi_perizinan)->format('d-m-Y'),
      ]);
    }

  }

  public function exportByJenisPerijinanPirt(Request $request, $kode_skpd = '')
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $perizinan = collect(explode(',', $params['perizinan']));


    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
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
      \DB::raw("(CASE WHEN profil_peserta.is_have_usaha = 1 THEN 'Memiliki Usaha' ELSE 'Tidak ada Usaha' END) as is_have_usaha"),
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'pirt.no_pirt as nomor_usaha',
      'pirt.nama_usaha',
      'pirt.komoditi',
      'pirt.dinas_pengampu',
      'pirt.alamat_usaha',
      'pirt.jenis_produk',
      'pirt.alamat_usaha',
      'pirt.nib',
      'ref_jenis_perizinan.nama as jenis_perizinan',

    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('pirt', 'pirt.nik', '=', 'profil_peserta.nik')
    ->join('ref_jenis_perizinan', 'ref_jenis_perizinan.id', '=', 'pirt.jenis_perizinan_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->where('ref_kelompok_sasaran.active', 1);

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

    // if ($params['perizinan'] != 'all') {
    //   $query = $query->where('peserta_perizinan.jenis_perizinan_id', $perizinan);
    // }

    $query = $query
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'No Whatsapp' => $data->ponsel,
        'Email' => $data->email,
        'Memiliki Usaha' => $data->is_have_usaha,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        // 'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        // 'Periode Terdaftar' => $data->periode,
        'Nomor PIRT' => preg_replace("/\r|\n/", "", $data->nomor_usaha),
        'Nama Usaha' => preg_replace("/\r|\n/", "", $data->nama_usaha),
        'Alamat Usaha' => preg_replace("/\r|\n/", "", $data->alamat_usaha),
        'Komoditi Usaha' => $data->komoditi,
        'Jenis Perizinan' => $data->jenis_perizinan,
        'Jenis Produk' => $data->jenis_produk,
        'NIB' => preg_replace("/\r|\n/", "", $data->nib),
        // 'Tanggal SK Perizinan' => $data->tanggal_sk ? Carbon::parse($data->tanggal_sk)->format('d-m-Y') : '-',
        // 'Tanggal Realisasi Perizinan' => Carbon::parse($data->tgl_realisasi_perizinan)->format('d-m-Y'),
      ]);
    }

  }

  public function exportBySertifikatHalal(Request $request, $kode_skpd = '')
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    // $perizinan = collect(explode(',', $params['perizinan']));


    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('sertifikat_halal')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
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
      \DB::raw("(CASE WHEN profil_peserta.is_have_usaha = 1 THEN 'Memiliki Usaha' ELSE 'Tidak ada Usaha' END) as is_have_usaha"),
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.periode',
      'sertifikat_halal.no_sert as no_sert',
      'sertifikat_halal.tgl_sert as tgl_sert',
      'sertifikat_halal.merk_dagang',
      'sertifikat_halal.komoditi',
      'sertifikat_halal.dinas_pengampu',
      'sertifikat_halal.alamat_usaha',
      'sertifikat_halal.jenis_produk',
      'sertifikat_halal.alamat_usaha',
      'sertifikat_halal.nib',
      'ref_jenis_perizinan.nama as jenis_perizinan',

    ])
    ->join('ptsp_perizinan_nib', 'sertifikat_halal.nib', '=', 'ptsp_perizinan_nib.nib')
    ->join('profil_peserta', 'profil_peserta.nik', '=', 'ptsp_perizinan_nib.nik')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_jenis_perizinan', 'ref_jenis_perizinan.id', '=', 'sertifikat_halal.jenis_perizinan_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->where('ref_kelompok_sasaran.active', 1);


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

    // if ($params['perizinan'] != 'all') {
    //   $query = $query->where('peserta_perizinan.jenis_perizinan_id', $perizinan);
    // }

    $query = $query
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'No Whatsapp' => $data->ponsel,
        'Email' => $data->email,
        'Memiliki Usaha' => $data->is_have_usaha,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_sert)->format('d-m-Y'),
        // 'Periode Terdaftar' => $data->periode,
        'Nomor PIRT' => preg_replace("/\r|\n/", "", $data->no_sert),
        'Nama Usaha' => preg_replace("/\r|\n/", "", $data->merk_dagang),
        'Alamat Usaha' => preg_replace("/\r|\n/", "", $data->alamat_usaha),
        'Komoditi Usaha' => $data->komoditi,
        'Jenis Perizinan' => $data->jenis_perizinan,
        'Jenis Produk' => $data->jenis_produk,
        'NIB' => preg_replace("/\r|\n/", "", $data->nib),
        // 'Tanggal SK Perizinan' => $data->tanggal_sk ? Carbon::parse($data->tanggal_sk)->format('d-m-Y') : '-',
        // 'Tanggal Realisasi Perizinan' => Carbon::parse($data->tgl_realisasi_perizinan)->format('d-m-Y'),
      ]);
    }

  }


  public function exportPesertaPerijinan(Request $request, $kode_skpd = '')
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'profil_peserta.alamat',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'profil_peserta.pendidikan',
      'profil_peserta.is_have_usaha',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'peserta_perizinan.nomor as nomor_usaha',
      'peserta_perizinan.nama_usaha',
      'peserta_perizinan.alamat_usaha',
      'ref_jenis_perizinan.nama as jenis_perizinan',
      'peserta_perizinan.tanggal_sk',
      'peserta_perizinan.created_at as tgl_realisasi_perizinan',
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_jenis_perizinan', 'ref_jenis_perizinan.id', '=', 'peserta_perizinan.jenis_perizinan_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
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
    ->where('ref_kelompok_sasaran.active', 1);

    if($params['tahun']!='all'){
      $query = $query
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('peserta_perizinan.created_at', $value);
        }
      });
    }

    $query = $query
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Memiliki Usaha' => $data->is_have_usaha,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Nomor Usaha' => preg_replace("/\r|\n/", "", $data->nomor_usaha),
        'Nama Usaha' => preg_replace("/\r|\n/", "", $data->nama_usaha),
        'Alamat Usaha' => preg_replace("/\r|\n/", "", $data->alamat_usaha),
        'Jenis Perizinan' => $data->jenis_perizinan,
        'Tanggal SK Perizinan' => $data->tanggal_sk ? Carbon::parse($data->tanggal_sk)->format('d-m-Y') : '-',
        'Tanggal Realisasi Perizinan' => Carbon::parse($data->tgl_realisasi_perizinan)->format('d-m-Y'),
      ]);
    }
  }

  public function ExportPesertaPerizinanHasNoDetails($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');
    $query = $table->select([
      'PROFIL_PESERTA.NAMA AS NAMA_LENGKAP',
      'PROFIL_PESERTA.NIK AS NIK',
      'PROFIL_PESERTA.TGL_LAHIR',
      'PROFIL_PESERTA.KK',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'PROFIL_PESERTA.ALAMAT AS ALAMAT',
      'PROFIL_PESERTA.NO_RT AS RT',
      'PROFIL_PESERTA.NO_RW AS RW',
      'PROFIL_PESERTA.KELURAHAN AS KELURAHAN',
      'PROFIL_PESERTA.KECAMATAN AS KECAMATAN',
      'PROFIL_PESERTA.KABUPATEN AS KABUPATEN',
      'PROFIL_PESERTA.PONSEL AS PONSEL',
      'PROFIL_PESERTA.EMAIL AS EMAIL',
      'PROFIL_PESERTA.PENDIDIKAN AS PENDIDIKAN',
      'PROFIL_KASATPEL.NAMA AS NAMA_KASATPEL',
      'PROFIL_KASATPEL.NRK',
      'PROFIL_PENDAMPING.NAMA AS NAMA_PENDAMPING',
      'PROFIL_PENDAMPING.IDPHL',
      'REF_SKPD.NAMA AS SKPD',
      'REF_KELOMPOK_SASARAN.NAMA AS KELOMPOK_SASARAN',
      'PROFIL_PESERTA.CREATED_AT AS TGL_DAFTAR',
      'PESERTA_KELOMPOK_SASARAN.PERIODE',
      'PESERTA_TAHAPAN.CREATED_AT AS TANGGAL_REALISASI_TAHAPAN'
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
    ->where('ref_tahapan.id', 7)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_perizinan) ');


    $query = $query
    ->orderBy('ref_tahapan.urutan', 'ASC')
    // ->limit(1)
    ->get();


    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama_lengkap,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'Nik' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'Rt' => $data->rt,
        'Rw' => $data->rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Nama Kasatpel' => $data->nama_kasatpel,
        'NRK' => $data->nrk,
        'Nama Pendamping' => $data->nama_pendamping,
        'IDPHL' => $data->idphl,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tgl Daftar' => $data->tgl_daftar,
        'Periode' => $data->periode,
        'Tgl Realisasi Tahapan' => $data->tanggal_realisasi_tahapan
      ]);
    }
  }



  public function ExportPesertaPendampinganHasNoDetails($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');
    $query = $table->select([
      'PROFIL_PESERTA.NAMA AS NAMA_LENGKAP',
      'PROFIL_PESERTA.NIK AS NIK',
      'PROFIL_PESERTA.ALAMAT AS ALAMAT',
      'PROFIL_PESERTA.TGL_LAHIR',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'PROFIL_PESERTA.KK',
      'PROFIL_PESERTA.NO_RT AS RT',
      'PROFIL_PESERTA.NO_RW AS RW',
      'PROFIL_PESERTA.KELURAHAN AS KELURAHAN',
      'PROFIL_PESERTA.KECAMATAN AS KECAMATAN',
      'PROFIL_PESERTA.KABUPATEN AS KABUPATEN',
      'PROFIL_PESERTA.PONSEL AS PONSEL',
      'PROFIL_PESERTA.EMAIL AS EMAIL',
      'PROFIL_PESERTA.PENDIDIKAN AS PENDIDIKAN',
      'PROFIL_KASATPEL.NAMA AS NAMA_KASATPEL',
      'PROFIL_KASATPEL.NRK',
      'PROFIL_PENDAMPING.NAMA AS NAMA_PENDAMPING',
      'PROFIL_PENDAMPING.IDPHL',
      'REF_SKPD.NAMA AS SKPD',
      'REF_KELOMPOK_SASARAN.NAMA AS KELOMPOK_SASARAN',
      'PROFIL_PESERTA.CREATED_AT AS TGL_DAFTAR',
      'PESERTA_KELOMPOK_SASARAN.PERIODE',
      'PESERTA_TAHAPAN.CREATED_AT AS TANGGAL_REALISASI_TAHAPAN'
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
      ->where('ref_tahapan.id', 6)
      ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pendampingan) ')
      ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM pendampingan_requests)');


    $query = $query
      ->orderBy('ref_tahapan.urutan', 'ASC')
      // ->limit(1)
      ->get();


    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama_lengkap,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'Nik' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'Rt' => $data->rt,
        'Rw' => $data->rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Nama Kasatpel' => $data->nama_kasatpel,
        'NRK' => $data->nrk,
        'Nama Pendamping' => $data->nama_pendamping,
        'IDPHL' => $data->idphl,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tgl Daftar' => $data->tgl_daftar,
        'Periode' => $data->periode,
        'Tgl Realisasi Tahapan' => $data->tanggal_realisasi_tahapan
      ]);
    }
  }
  public function exportPesertaPelatihanHasNoDetail($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');
    $query = $table->select([
      'PROFIL_PESERTA.NAMA AS NAMA_LENGKAP',
      'PROFIL_PESERTA.NIK AS NIK',
      'PROFIL_PESERTA.ALAMAT AS ALAMAT',
      'PROFIL_PESERTA.NO_RT AS RT',
      'PROFIL_PESERTA.KK',
      'PROFIL_PESERTA.TGL_LAHIR',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'PROFIL_PESERTA.NO_RW AS RW',
      'PROFIL_PESERTA.KELURAHAN AS KELURAHAN',
      'PROFIL_PESERTA.KECAMATAN AS KECAMATAN',
      'PROFIL_PESERTA.KABUPATEN AS KABUPATEN',
      'PROFIL_PESERTA.PONSEL AS PONSEL',
      'PROFIL_PESERTA.EMAIL AS EMAIL',
      'PROFIL_PESERTA.PENDIDIKAN AS PENDIDIKAN',
      'PROFIL_KASATPEL.NAMA AS NAMA_KASATPEL',
      'PROFIL_KASATPEL.NRK',
      'PROFIL_PENDAMPING.NAMA AS NAMA_PENDAMPING',
      'PROFIL_PENDAMPING.IDPHL',
      'REF_SKPD.NAMA AS SKPD',
      'REF_KELOMPOK_SASARAN.NAMA AS KELOMPOK_SASARAN',
      'PROFIL_PESERTA.CREATED_AT AS TGL_DAFTAR',
      'PESERTA_KELOMPOK_SASARAN.PERIODE',
      'PESERTA_TAHAPAN.CREATED_AT AS TANGGAL_REALISASI_TAHAPAN'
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
      ->where('ref_tahapan.id', 2)
      ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pelatihan) ')
      ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pelatihan_kolaborasi)');


    $query = $query
      ->orderBy('ref_tahapan.urutan', 'ASC')
      // ->limit(1)
      ->get();


    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama_lengkap,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'Nik' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'Rt' => $data->rt,
        'Rw' => $data->rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Nama Kasatpel' => $data->nama_kasatpel,
        'NRK' => $data->nrk,
        'Nama Pendamping' => $data->nama_pendamping,
        'IDPHL' => $data->idphl,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tgl Daftar' => $data->tgl_daftar,
        'Periode' => $data->periode,
        'Tgl Realisasi Tahapan' => $data->tanggal_realisasi_tahapan
      ]);
    }
  }

  /*
    public function exportPesertaPemasaran(Request $request, $kode_skpd = '')
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));
  */

  public function exportPemasaranHasNoDetails($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');
    $query = $table->select([
      'PROFIL_PESERTA.NAMA AS NAMA_LENGKAP',
      'PROFIL_PESERTA.NIK AS NIK',
      'PROFIL_PESERTA.kk',
      \DB::raw("(CASE WHEN PROFIL_PESERTA.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'PROFIL_PESERTA.status_keluarga',
      'PROFIL_PESERTA.ALAMAT AS ALAMAT',
      'PROFIL_PESERTA.NO_RT AS RT',
      'PROFIL_PESERTA.NO_RW AS RW',
      'PROFIL_PESERTA.KELURAHAN AS KELURAHAN',
      'PROFIL_PESERTA.KECAMATAN AS KECAMATAN',
      'PROFIL_PESERTA.KABUPATEN AS KABUPATEN',
      'PROFIL_PESERTA.PONSEL AS PONSEL',
      'PROFIL_PESERTA.EMAIL AS EMAIL',
      'PROFIL_PESERTA.PENDIDIKAN AS PENDIDIKAN',
      'PROFIL_KASATPEL.NAMA AS NAMA_KASATPEL',
      'PROFIL_KASATPEL.NRK',
      'PROFIL_PENDAMPING.NAMA AS NAMA_PENDAMPING',
      'PROFIL_PENDAMPING.IDPHL',
      'REF_SKPD.NAMA AS SKPD',
      'REF_KELOMPOK_SASARAN.NAMA AS KELOMPOK_SASARAN',
      'PROFIL_PESERTA.CREATED_AT AS TGL_DAFTAR',
      'PESERTA_KELOMPOK_SASARAN.PERIODE',
      'PESERTA_TAHAPAN.CREATED_AT AS TANGGAL_REALISASI_TAHAPAN'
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
    ->where('ref_tahapan.id', 8)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pemasaran) ');


    $query = $query
    ->orderBy('ref_tahapan.urutan', 'ASC')
    // ->limit(1)
    ->get();


    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama_lengkap,
        'Jenis Kelamin' => $data->gender,
        'Nik' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'Rt' => $data->rt,
        'Rw' => $data->rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Nama Kasatpel' => $data->nama_kasatpel,
        'NRK' => $data->nrk,
        'Nama Pendamping' => $data->nama_pendamping,
        'IDPHL' => $data->idphl,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tgl Daftar' => $data->tgl_daftar,
        'Periode' => $data->periode,
        'Tgl Realisasi Tahapan' => $data->tanggal_realisasi_tahapan
      ]);
    }
  }

  public function exportPesertaPemasaran(Request $request, $kode_skpd = '')
  {
    $date = Carbon::now();
    $thn_sekarang = $date->format('Y');
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));

    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'profil_peserta.alamat',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'profil_peserta.pendidikan',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      \DB::raw("(SELECT NAMA FROM REF_SKPD WHERE KODE=REF_EVENTS.NAMA_PENYELENGGARA AND TAHUN_AKTIF=$thn_sekarang) as nama_skpd_penyelenggara"),
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      \DB::raw("(SELECT NAMA FROM REF_SKPD WHERE id = PROFIL_PENDAMPING.SKPD_ID) as skpd"),
      'ref_events.nama_event',
      'ref_events.jadwal_pelaksanaan_mulai as tanggal_pelaksanaan_mulai',
      'ref_events.jadwal_pelaksanaan_selesai as tanggal_pelaksanaan_selesai',
   //   'peserta_profil_usaha.nama_usaha',
      'users_profil_usaha.nama_komersil as nama_usaha',
      'users_profil_usaha.jenis_usaha',
      'peserta_events.is_validated as status',
      'event_peserta_indikators.omset as omset',
      'event_peserta_indikators.jumlah_transaksi as jumlah_transaksi',
      'event_peserta_indikators.is_validated as status_indikator',
    //  \DB::raw("NVL(SUM(qris_transaction.trx_amount),0) as omset_qris"),
    //  \DB::raw("NVL(COUNT(qris_transaction.id),0) as jml_trx_qris"),
     \DB::raw("( SELECT count( qris_transaction.trx_id ) FROM qris_transaction WHERE qris_transaction.owner_nik = peserta_events.nik AND TO_CHAR(qris_transaction.trx_time, 'yyyy-mm-dd') BETWEEN TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_mulai, 'yyyy-mm-dd') AND TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd' )) AS jml_trx_qris"),
     \DB::raw("NVL(( SELECT sum( qris_transaction.trx_amount ) FROM qris_transaction WHERE qris_transaction.owner_nik = peserta_events.nik AND TO_CHAR(qris_transaction.trx_time, 'yyyy-mm-dd') BETWEEN TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_mulai, 'yyyy-mm-dd') AND TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd' )),0) AS omset_qris")
      
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_events', 'peserta_events.nik', '=', 'profil_peserta.nik')
    ->join('users','users.username','=','peserta_events.nik')
    ->join('users_profil_usaha','users_profil_usaha.user_id','=','users.id')
    ->leftJoin('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', '=', 'peserta_events.id')
    ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');
    //dd(getQueries($query));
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

    $query = $query->where('ref_kelompok_sasaran.active', 1);


    if($params['tahun']!='all'){
      $query = $query
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('peserta_events.created_at', $value);
        }
      });
    }
   
    $query = $query
    ->orderBy('profil_peserta.nik')
    ->get();
 
  
    foreach ($query as $data) {
       
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Nama Event' => $data->nama_event,
        'SKPD Penyelenggara' => $data->nama_skpd_penyelenggara,
        'Tanggal Pelaksanaan' => Carbon::parse($data->tanggal_pelaksanaan_mulai)->format('d-m-Y'),
        'Nama Usaha yang Ikut Event' => $data->nama_usaha,
        'Jenis Usaha' => $data->jenis_usaha,
        'Status' => $data->status == null ? 'Menunggu' : ($data->status == 1 ? 'Tervalidasi' : 'Ditolak'),
        'Omset Event' => $data->omset,
        'Jumlah Transaksi Event' => $data->jumlah_transaksi,
        'Omset QRIS' => $data->omset_qris,
        'Jumlah Transaksi QRIS' => $data->jml_trx_qris,
        'Indikator Tervalidasi (Sudah/Belum)' => $data->status_indikator == null ? 'Menunggu' : ($data->status_indikator == 1 ? 'Sudah' : 'Belum'),
      ]);
    }
  }

  public function exportEventDilaksanakan(Request $request, $kode_skpd = '')
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
   // dd($params['tahun']);
    $years = collect(explode(',', $params['tahun']));
   // dd($years);
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');
    $date = \Carbon\Carbon::now();
    $currYear = $date->format('Y');

    $profil = auth()->user()->profil;

    $event_indikator = \DB::connection(config('database.replica'))
    ->table('event_peserta_indikators')
    ->select([
      'event_peserta_indikators.omset',
      'event_peserta_indikators.jumlah_transaksi',
      'peserta_events.event_id'
    ])
    ->join('peserta_events', 'peserta_events.id', '=', 'event_peserta_indikators.peserta_event_id')
    ->where('event_peserta_indikators.is_validated', 1);
 
    $query = \DB::connection(config('database.replica'))
    ->table('ref_events')
    ->select([
      'ref_events.id',
      'ref_events.nama_event',
   
      'ref_skpd.nama as nama_skpd_penyelenggara',
      'ref_events.jadwal_pelaksanaan_mulai',
      'ref_events.jadwal_pelaksanaan_selesai',
      \DB::raw("TO_CHAR(ref_events.created_at, 'YYYY') as tahun"),
      'ref_events.lokasi',
      'ref_events.pembiayaan',
      'ref_events.penanggung_jawab',
      'ref_events.phone_penanggung_jawab',
      'profil_kasatpel.nama as kasatpel',
      'ref_events.jumlah_tenan',
      \DB::raw("(select COUNT(peserta_events.id) FROM peserta_events WHERE peserta_events.EVENT_ID = REF_EVENTS.ID) as kuota_terpakai"),
      'ref_events.jumlah_pengunjung',
      'ref_events.is_validated',
      \DB::raw("SUM(event_indikator.omset) as omset"),
      \DB::raw("SUM(event_indikator.jumlah_transaksi) as jumlah_transaksi"),
    ])
    ->join('profil_admin', 'profil_admin.nrk', '=', 'ref_events.created_by')
    ->leftjoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'ref_events.kasatpel')
  //  ->join('ref_skpd as skpd_penyelenggara',\DB::raw( 'skpd_penyelenggara.kode'), '=', 'ref_events.nama_penyelenggara')
   /*
    ->join('ref_skpd', function ($join) use ($currYear) {
      $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd')
      ->where('ref_skpd.tahun_aktif', $currYear);
    })
   */
  ->join('ref_skpd', function ($join) use ($currYear) {
    $join->on('ref_skpd.kode', '=', 'ref_events.nama_penyelenggara')
    ->where('ref_skpd.tahun_aktif', $currYear);
  })
    ->leftJoinSub($event_indikator, 'event_indikator', function ($join) {
      $join->on('ref_events.id', '=', 'event_indikator.event_id');
    });

    // if (auth()->user()->isPendamping()) {
    //   $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    // }

    // if (auth()->user()->isKasatpel()) {
    //   $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    //   ->where('profil_pendamping.kasatpel_id', $profil->id);
    // }
   // dd($kode_skpd);
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        // $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        $query = $query->where('ref_skpd.kode','=',$kode_skpd);
      }
    }
    // condition for all years
    if($params['tahun']!='all'){
      $query = $query
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('ref_events.jadwal_pelaksanaan_mulai', $value);
        }
      });
    }


    // condition for all years
    if($params['tahun']!='all'){
      $query = $query
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('ref_events.jadwal_pelaksanaan_mulai', $value);
        }
      });
    }

    $query = $query
    ->orderBy('ref_events.jadwal_pelaksanaan_mulai')
    ->groupBy([
      'ref_events.id',
      'ref_events.nama_event',
     
      'ref_skpd.nama' ,
      'ref_events.jadwal_pelaksanaan_mulai',
      'ref_events.jadwal_pelaksanaan_selesai',
      \DB::raw("TO_CHAR(ref_events.created_at, 'YYYY')"),
      'ref_events.lokasi',
      'ref_events.pembiayaan',
      'ref_events.penanggung_jawab',
      'ref_events.phone_penanggung_jawab',
      'profil_kasatpel.nama',
      'ref_events.jumlah_tenan',
      'ref_events.jumlah_pengunjung',
      'ref_events.is_validated',
    ])
    ->get();
 //  dd(getQueries($query));


    foreach ($query as $data) {
      yield collect([
        'Nama Event' => $data->nama_event,
        'SKPD Penyelenggara' => $data->nama_skpd_penyelenggara,
        'Tahun Event' => $data->tahun,
        'Jadwal Pelaksanaan' => $data->jadwal_pelaksanaan_mulai. ' - ' . $data->jadwal_pelaksanaan_selesai,
        'Lokasi' => $data->lokasi,
        'Pembiayaan' => strtoupper($data->pembiayaan),
        'Penanggung Jawab' => $data->penanggung_jawab,
        'Nomor Penanggung Jawab' => $data->phone_penanggung_jawab,
        'Kasatpel Penanggung Jawab Event' => $data->kasatpel,
        'Jumlah Tenan' => $data->jumlah_tenan,
        'Kuota Terpakai' => $data->kuota_terpakai,
        'Jumlah Pengunjung' => $data->jumlah_pengunjung,
        'Omset Event' => $data->omset,
        'Jumlah Transaksi Event' => $data->jumlah_transaksi,
        'Event Indikator' => $data->is_validated ? 'Tervalidasi' : 'Belum Divalidasi',
      ]);
    }
  }

  public function exportPesertaPelaporanKeuangan(Request $request, $kode_skpd = '')
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.kk',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'profil_peserta.alamat',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'profil_peserta.pendidikan',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'peserta_laporan_keuangan.bulan',
      'peserta_laporan_keuangan.tahun',
      'peserta_laporan_keuangan.nilai_aset',
      'peserta_laporan_keuangan.nilai_kewajiban',
      'peserta_laporan_keuangan.nilai_modal',
      'peserta_laporan_keuangan.saldo_laba_total',
      'peserta_laporan_keuangan.created_at as tahun_ditambahkan',
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_laporan_keuangan', 'peserta_laporan_keuangan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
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
    ->where('ref_kelompok_sasaran.active', 1);

    if($params['tahun']!='all'){
      $query = $query
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('peserta_laporan_keuangan.created_at', $value);
        }
      });
    }

    $query = $query
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Bulan Pelaporan' => $data->bulan,
        'Tahun Pelaporan' => $data->tahun,
        'Nilai Aset' => $data->nilai_aset,
        'Nilai Kewajiban' => $data->nilai_kewajiban,
        'Nilai Modal' => $data->nilai_modal,
        'Saldo Laba Total' => $data->saldo_laba_total,
        'Tahun Ditambahkan' => Carbon::parse($data->tahun_ditambahkan)->format('Y'),
      ]);
    }
  }

  public function exportPelaporanKeuanganHasNoDetail($kode_skpd = '')
  {
    $profil = auth()->user()->profil;

    $table = \DB::connection(config('database.replica'))->table('profil_peserta');
    $query = $table->select([
      'PROFIL_PESERTA.NAMA AS NAMA_LENGKAP',
      'PROFIL_PESERTA.NIK AS NIK',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'PROFIL_PESERTA.status_keluarga',
      'PROFIL_PESERTA.KK',
      'PROFIL_PESERTA.ALAMAT AS ALAMAT',
      'PROFIL_PESERTA.NO_RT AS RT',
      'PROFIL_PESERTA.NO_RW AS RW',
      'PROFIL_PESERTA.KELURAHAN AS KELURAHAN',
      'PROFIL_PESERTA.KECAMATAN AS KECAMATAN',
      'PROFIL_PESERTA.KABUPATEN AS KABUPATEN',
      'PROFIL_PESERTA.PONSEL AS PONSEL',
      'PROFIL_PESERTA.EMAIL AS EMAIL',
      'PROFIL_PESERTA.PENDIDIKAN AS PENDIDIKAN',
      'PROFIL_KASATPEL.NAMA AS NAMA_KASATPEL',
      'PROFIL_KASATPEL.NRK',
      'PROFIL_PENDAMPING.NAMA AS NAMA_PENDAMPING',
      'PROFIL_PENDAMPING.IDPHL',
      'REF_SKPD.NAMA AS SKPD',
      'REF_KELOMPOK_SASARAN.NAMA AS KELOMPOK_SASARAN',
      'PROFIL_PESERTA.CREATED_AT AS TGL_DAFTAR',
      'PESERTA_KELOMPOK_SASARAN.PERIODE',
      'PESERTA_TAHAPAN.CREATED_AT AS TANGGAL_REALISASI_TAHAPAN'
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
    ->where('ref_tahapan.id', 9)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_laporan_keuangan) ');


    $query = $query
    ->orderBy('ref_tahapan.urutan', 'ASC')
    // ->limit(1)
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama_lengkap,
        'Jenis Kelamin' => $data->gender,
        'Nik' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'Rt' => $data->rt,
        'Rw' => $data->rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Nama Kasatpel' => $data->nama_kasatpel,
        'NRK' => $data->nrk,
        'Nama Pendamping' => $data->nama_pendamping,
        'IDPHL' => $data->idphl,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tgl Daftar' => $data->tgl_daftar,
        'Periode' => $data->periode,
        'Tgl Realisasi Tahapan' => $data->tanggal_realisasi_tahapan
      ]);
    }

  }

  public function exportPesertaTidakPunyaDetail($kode_skpd = '')
  {
    // $hashids = new Hashids(base64_encode(config('app.name')), 5);
    // $decode = $hashids->decodeHex($request->params);
    // $params = collect(json_decode(pack("H*", $decode)));
    // if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'PROFIL_PESERTA.NAMA AS NAMA_LENGKAP',
      'PROFIL_PESERTA.NIK AS NIK',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
      'PROFIL_PESERTA.ALAMAT AS ALAMAT',
      'PROFIL_PESERTA.NO_RT AS RT',
      'PROFIL_PESERTA.NO_RW AS RW',
      'PROFIL_PESERTA.KELURAHAN AS KELURAHAN',
      'PROFIL_PESERTA.KECAMATAN AS KECAMATAN',
      'PROFIL_PESERTA.KABUPATEN AS KABUPATEN',
      'PROFIL_PESERTA.PONSEL AS PONSEL',
      'PROFIL_PESERTA.EMAIL AS EMAIL',
      'PROFIL_PESERTA.PENDIDIKAN AS PENDIDIKAN',
      'PROFIL_KASATPEL.NAMA AS NAMA_KASATPEL',
      'PROFIL_KASATPEL.NRK',
      'PROFIL_PENDAMPING.NAMA AS NAMA_PENDAMPING',
      'PROFIL_PENDAMPING.IDPHL',
      'REF_SKPD.NAMA AS SKPD',
      'REF_KELOMPOK_SASARAN.NAMA AS KELOMPOK_SASARAN',
      'PROFIL_PESERTA.CREATED_AT AS TGL_DAFTAR',
      'PESERTA_KELOMPOK_SASARAN.PERIODE',
      'PESERTA_TAHAPAN.CREATED_AT AS TANGGAL_REALISASI_TAHAPAN'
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
    ->where('ref_tahapan.id', 10)
    ->whereRaw('profil_peserta.id NOT IN(SELECT peserta_id FROM peserta_pemodalan) ');


    $query = $query
    ->orderBy('ref_tahapan.urutan', 'ASC')
    // ->limit(1)
    ->get();

    // dd($query);
    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama_lengkap,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'Nik' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'Rt' => $data->rt,
        'Rw' => $data->rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Nama Kasatpel' => $data->nama_kasatpel,
        'NRK' => $data->nrk,
        'Nama Pendamping' => $data->nama_pendamping,
        'IDPHL' => $data->idphl,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tgl Daftar' => $data->tgl_daftar,
        'Periode' => $data->periode,
        'Tgl Realisasi Tahapan' => $data->tanggal_realisasi_tahapan

      ]);
    }
  }

  public function exportPesertaPemodalan(Request $request, $kode_skpd = '')
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($request->params);
    $params = collect(json_decode(pack("H*", $decode)));
    $years = collect(explode(',', $params['tahun']));
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.tgl_lahir',
      \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
      'profil_peserta.status_keluarga',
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
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_kelompok_sasaran.created_at as tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'peserta_pemodalan.bulan',
      'peserta_pemodalan.tahun',
      'peserta_pemodalan.nilai_modal',
      'peserta_pemodalan.asal_modal',
      'peserta_pemodalan.keterangan',
      'peserta_pemodalan.status',
      'peserta_pemodalan.created_at as tahun_realisasi',
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_pemodalan', 'peserta_pemodalan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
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
    ->where('ref_kelompok_sasaran.active', 1);

    if($params['tahun']!='all'){
      $query = $query
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('peserta_pemodalan.created_at', $value);
        }
      });
    }

    $query = $query
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'Nama Lengkap' => $data->nama,
        'Jenis Kelamin' => $data->gender,
        'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
        'NIK' => $data->nik,
        'No KK' => $data->kk,
        'Status KK' => $data->status_keluarga,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Pendamping' => $data->pendamping,
        'Kasatpel' => $data->kasatpel,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Terdaftar' => Carbon::parse($data->tgl_daftar)->format('d-m-Y'),
        'Periode Terdaftar' => $data->periode,
        'Bulan' => $data->bulan,
        'Tahun' => $data->tahun,
        'Nilai Modal' => $data->nilai_modal,
        'Asal Modal' => $data->asal_modal,
        'Keterangan' => preg_replace("/\r|\n/", "", $data->keterangan),
        'Status' => $data->status,
        'Tahun Realisasi' => $data->tahun_realisasi,
      ]);
    }
  }


// CAPAIAN REALISASI START
// Pendaftaran Start
public function exportCaprealPesertaPendaftaran(Request $request, $kode_skpd = '') {
  $hashids = new Hashids(base64_encode(config('app.name')), 5);
  $decode = $hashids->decodeHex($request->params);
  $params = collect(json_decode(pack("H*", $decode)));

  // $type = collect(explode(',', $params['type']));


  if($params['tahun']!='all')
    $years = collect(explode(',', $params['tahun']));
  else
    $years = 'all';

  if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

  $profil = auth()->user()->profil;

  $query = \DB::connection(config('database.replica'))
  ->table('profil_peserta')
  ->select([
    'profil_peserta.nik',
    'profil_peserta.nama as nama_peserta',
    'profil_peserta.alamat',
    'profil_peserta.no_rt',
    'profil_peserta.no_rw',
    'profil_peserta.kelurahan',
    'profil_peserta.kecamatan',
    'profil_peserta.kabupaten',
    'profil_peserta.ponsel',
    'profil_peserta.email',
    'profil_peserta.kk',
    'profil_peserta.tgl_lahir',
    \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
    'profil_peserta.status_keluarga',
    'profil_peserta.pendidikan',
    'profil_peserta.disabilitas',
    'profil_pendamping.nama as pendamping',
    'profil_kasatpel.nama as kasatpel',
    'ref_skpd.nama as skpd',
    'ref_kelompok_sasaran.nama as kelompok_sasaran',
    'peserta_kelompok_sasaran.created_at as tgl_daftar',
    'peserta_kelompok_sasaran.periode'
  ])
  ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
  ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
  ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
  ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
  ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
  ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
  ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

  //dd(getQueries($query));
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
   ->where('ref_kelompok_sasaran.active', 1);

  if ($years != 'all') {
    $query = $query
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where('peserta_kelompok_sasaran.periode', $value);
      }
    })
    ->where('ref_tahapan.urutan', 1)
    
    ->get();
  } else {
    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)

    ->where('ref_tahapan.urutan', 1)
    ->get();
    // ->groupBy('ref_tahapan.nama')
  }

  //dd($query);

  //dd(getQueries($query));

  //dd(getQueries($query));


  foreach ($query as $data) {
    yield collect([
      'Nama Lengkap' => $data->nama_peserta,
      'Jenis Kelamin' => $data->gender,
      'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
      'NIK' => $data->nik,
      'NO KK' => $data->kk,
      'Status KK' => $data->status_keluarga,
      'Alamat' => $data->alamat,
      'RT' => $data->no_rt,
      'RW' => $data->no_rw,
      'Kelurahan' => $data->kelurahan,
      'Kecamatan' => $data->kecamatan,
      'Kabupaten' => $data->kabupaten,
      'Ponsel' => $data->ponsel,
      'Email' => $data->email,
      'Pendidikan' => $data->pendidikan,
      'Pendamping' => $data->pendamping,
      'Kasatpel' => $data->kasatpel,
      'SKPD' => $data->skpd,
      'Kelompok Sasaran' => $data->kelompok_sasaran,
      'Tanggal Terdaftar' => $data->tgl_daftar,
      'Periode Terdaftar' => $data->periode,
      'Disabilitas' => $data->disabilitas ? 'Disabilitas' : 'Non Disabilitas',
    ]);
  }
}
// Pendaftaran End

// pelatihan Start
public function exportCaprealPesertaPelatihan(Request $request, $kode_skpd = '') {
  $hashids = new Hashids(base64_encode(config('app.name')), 5);
  $decode = $hashids->decodeHex($request->params);
  $params = collect(json_decode(pack("H*", $decode)));

  // $type = collect(explode(',', $params['type']));


  if($params['tahun']!='all')
    $years = collect(explode(',', $params['tahun']));
  else
    $years = 'all';

  if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

  $profil = auth()->user()->profil;

  $query = \DB::connection(config('database.replica'))
  ->table('profil_peserta')
  ->select([
    'profil_peserta.nik',
    'profil_peserta.kk',
    \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
    'profil_peserta.status_keluarga',
    'profil_peserta.tgl_lahir',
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
    'profil_pendamping.nama as pendamping',
    'profil_kasatpel.nama as kasatpel',
    'ref_skpd.nama as skpd',
    'ref_kelompok_sasaran.nama as kelompok_sasaran',
    'peserta_kelompok_sasaran.created_at as tgl_daftar',
    'peserta_kelompok_sasaran.periode'
  ])
  ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
  ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
  ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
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
   ->where('ref_kelompok_sasaran.active', 1);

  if ($years != 'all') {
    $query = $query
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where('peserta_kelompok_sasaran.periode', $value);
      }
    })
    ->where('ref_tahapan.urutan', 2)
  //dd(getQueries($query));
      ->get();
  } else {
    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)

    ->where('ref_tahapan.urutan', 2)
    ->get();
    // ->groupBy('ref_tahapan.nama')
  }


  foreach ($query as $data) {
    yield collect([
      'Nama Lengkap' => $data->nama,
      'Jenis Kelamin' => $data->gender,
      'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
      'NIK' => $data->nik,
      'No KK' => $data->kk,
      'Status KK' => $data->status_keluarga,
      'Alamat' => $data->alamat,
      'RT' => $data->no_rt,
      'RW' => $data->no_rw,
      'Kelurahan' => $data->kelurahan,
      'Kecamatan' => $data->kecamatan,
      'Kabupaten' => $data->kabupaten,
      'Ponsel' => $data->ponsel,
      'Email' => $data->email,
      'Pendidikan' => $data->pendidikan,
      'Pendamping' => $data->pendamping,
      'Kasatpel' => $data->kasatpel,
      'SKPD' => $data->skpd,
      'Kelompok Sasaran' => $data->kelompok_sasaran,
      'Tanggal Terdaftar' => $data->tgl_daftar,
      'Periode Terdaftar' => $data->periode,
    ]);
  }
}
// Pelatihan End

// pendampingan Start
public function exportCaprealPesertaPendampingan(Request $request, $kode_skpd = '') {
  $hashids = new Hashids(base64_encode(config('app.name')), 5);
  $decode = $hashids->decodeHex($request->params);
  $params = collect(json_decode(pack("H*", $decode)));

  // $type = collect(explode(',', $params['type']));


  if($params['tahun']!='all')
    $years = collect(explode(',', $params['tahun']));
  else
    $years = 'all';

  if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

  $profil = auth()->user()->profil;

  $query = \DB::connection(config('database.replica'))
  ->table('profil_peserta')
  ->select([
    'profil_peserta.nik',
    'profil_peserta.kk',
    \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
    'profil_peserta.status_keluarga',
    'profil_peserta.tgl_lahir',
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
    'profil_pendamping.nama as pendamping',
    'profil_kasatpel.nama as kasatpel',
    'ref_skpd.nama as skpd',
    'ref_kelompok_sasaran.nama as kelompok_sasaran',
    'peserta_kelompok_sasaran.created_at as tgl_daftar',
    'peserta_kelompok_sasaran.periode'
  ])
  ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
  ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
  ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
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
   ->where('ref_kelompok_sasaran.active', 1);

  if ($years != 'all') {
    $query = $query
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where('peserta_kelompok_sasaran.periode', $value);
      }
    })
    ->where('ref_tahapan.urutan', 3)
    ->get();
  } else {
    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)

    ->where('ref_tahapan.urutan', 3)
    ->get();
    // ->groupBy('ref_tahapan.nama')
  }


  foreach ($query as $data) {
    yield collect([
      'Nama Lengkap' => $data->nama,
      'Jenis Kelamin' => $data->gender,
      'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
      'NIK' => $data->nik,
      'No KK' => $data->kk,
      'Status KK' => $data->status_keluarga,
      'Alamat' => $data->alamat,
      'RT' => $data->no_rt,
      'RW' => $data->no_rw,
      'Kelurahan' => $data->kelurahan,
      'Kecamatan' => $data->kecamatan,
      'Kabupaten' => $data->kabupaten,
      'Ponsel' => $data->ponsel,
      'Email' => $data->email,
      'Pendidikan' => $data->pendidikan,
      'Pendamping' => $data->pendamping,
      'Kasatpel' => $data->kasatpel,
      'SKPD' => $data->skpd,
      'Kelompok Sasaran' => $data->kelompok_sasaran,
      'Tanggal Terdaftar' => $data->tgl_daftar,
      'Periode Terdaftar' => $data->periode,
    ]);
  }
}
// Pendampingan End

// perijinan Start
public function exportCaprealPesertaPerijianan(Request $request, $kode_skpd = '') {
  $hashids = new Hashids(base64_encode(config('app.name')), 5);
  $decode = $hashids->decodeHex($request->params);
  $params = collect(json_decode(pack("H*", $decode)));

  // $type = collect(explode(',', $params['type']));


  if($params['tahun']!='all')
    $years = collect(explode(',', $params['tahun']));
  else
    $years = 'all';

  if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

  $profil = auth()->user()->profil;

  $query = \DB::connection(config('database.replica'))
  ->table('profil_peserta')
  ->select([
    \DB::raw(" DISTINCT(profil_peserta.nik) "),
    'profil_peserta.kk',
    'profil_peserta.tgl_lahir',
    \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
    'profil_peserta.status_keluarga',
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
    'profil_pendamping.nama as pendamping',
    'profil_kasatpel.nama as kasatpel',
    'ref_skpd.nama as skpd',
    'ref_kelompok_sasaran.nama as kelompok_sasaran',
    'peserta_kelompok_sasaran.created_at as tgl_daftar',
    'peserta_kelompok_sasaran.periode'
  ])
  ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
  ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
  ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
  ->leftjoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
  ->leftjoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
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
   ->where('ref_kelompok_sasaran.active', 1);


  



  if ($years != 'all') {
    $query = $query
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where('peserta_kelompok_sasaran.periode', $value);
      }
    })
    ->where('ref_tahapan.urutan', 4)
    ->get();
  } else {
    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)

    ->where('ref_tahapan.urutan', 4)
    ->get();
    // ->groupBy('ref_tahapan.nama')
  }

 

  foreach ($query as $data) {
    yield collect([
      'Nama Lengkap' => $data->nama,
      'Jenis Kelamin' => $data->gender,
      'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
      'NIK' => $data->nik,
      'No KK' => $data->kk,
      'Status KK' => $data->status_keluarga,
      'Alamat' => $data->alamat,
      'RT' => $data->no_rt,
      'RW' => $data->no_rw,
      'Kelurahan' => $data->kelurahan,
      'Kecamatan' => $data->kecamatan,
      'Kabupaten' => $data->kabupaten,
      'Ponsel' => $data->ponsel,
      'Email' => $data->email,
      'Pendidikan' => $data->pendidikan,
      'Pendamping' => $data->pendamping,
      'Kasatpel' => $data->kasatpel,
      'SKPD' => $data->skpd,
      'Kelompok Sasaran' => $data->kelompok_sasaran,
      'Tanggal Terdaftar' => $data->tgl_daftar,
      'Periode Terdaftar' => $data->periode,
    ]);
  }
}
// Perijinan End

// pemasaran Start
public function exportCaprealPesertaPemasaran(Request $request, $kode_skpd = '') {
  $hashids = new Hashids(base64_encode(config('app.name')), 5);
  $decode = $hashids->decodeHex($request->params);
  $params = collect(json_decode(pack("H*", $decode)));

  // $type = collect(explode(',', $params['type']));


  if($params['tahun']!='all')
    $years = collect(explode(',', $params['tahun']));
  else
    $years = 'all';

  if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

  $profil = auth()->user()->profil;

  $query = \DB::connection(config('database.replica'))
  ->table('profil_peserta')
  ->select([
    'profil_peserta.nik',
    'profil_peserta.kk',
    'profil_peserta.tgl_lahir',
    \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
    'profil_peserta.status_keluarga',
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
    'profil_pendamping.nama as pendamping',
    'profil_kasatpel.nama as kasatpel',
    'ref_skpd.nama as skpd',
    'ref_kelompok_sasaran.nama as kelompok_sasaran',
    'peserta_kelompok_sasaran.created_at as tgl_daftar',
    'peserta_kelompok_sasaran.periode'
  ])
  ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
  ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
  ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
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
  $query = $query->where('ref_kelompok_sasaran.active', 1);

  //dd(getQueries($query));

  if ($years != 'all') {
    $query = $query
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where('peserta_kelompok_sasaran.periode', $value);
      }
    })
    ->where('ref_tahapan.urutan', 5)
    ->get();
  } else {
    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)

    ->where('ref_tahapan.urutan', 5)
    ->get();
    // ->groupBy('ref_tahapan.nama')
  }
 // dd(getQueries($query));

  foreach ($query as $data) {
    yield collect([
      'Nama Lengkap' => $data->nama,
      'Jenis Kelamin' => $data->gender,
      'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
      'NIK' => $data->nik,
      'No KK' => $data->kk,
      'Status KK' => $data->status_keluarga,
      'Alamat' => $data->alamat,
      'RT' => $data->no_rt,
      'RW' => $data->no_rw,
      'Kelurahan' => $data->kelurahan,
      'Kecamatan' => $data->kecamatan,
      'Kabupaten' => $data->kabupaten,
      'Ponsel' => $data->ponsel,
      'Email' => $data->email,
      'Pendidikan' => $data->pendidikan,
      'Pendamping' => $data->pendamping,
      'Kasatpel' => $data->kasatpel,
      'SKPD' => $data->skpd,
      'Kelompok Sasaran' => $data->kelompok_sasaran,
      'Tanggal Terdaftar' => $data->tgl_daftar,
      'Periode Terdaftar' => $data->periode,
    ]);
  }
}
// Pemasaran End

// pelaporankeuangan Start
public function exportCaprealPesertaPelaporanKeuangan(Request $request, $kode_skpd = '') {
  $hashids = new Hashids(base64_encode(config('app.name')), 5);
  $decode = $hashids->decodeHex($request->params);
  $params = collect(json_decode(pack("H*", $decode)));

  // $type = collect(explode(',', $params['type']));


  if($params['tahun']!='all')
    $years = collect(explode(',', $params['tahun']));
  else
    $years = 'all';

  if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

  $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        'profil_peserta.nik',
        'profil_peserta.kk',
        'profil_peserta.tgl_lahir',
        \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
        'profil_peserta.status_keluarga',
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
        'profil_pendamping.nama as pendamping',
        'profil_kasatpel.nama as kasatpel',
        'ref_skpd.nama as skpd',
        'ref_kelompok_sasaran.nama as kelompok_sasaran',
        'peserta_kelompok_sasaran.created_at as tgl_daftar',
        'peserta_kelompok_sasaran.periode'
      ])
      ->join('V_DASHBOARD_UTAMA_LAPORAN_KEUANGAN', 'V_DASHBOARD_UTAMA_LAPORAN_KEUANGAN.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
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
   ->where('ref_kelompok_sasaran.active', 1);

  if ($years != 'all') {
    $query = $query
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'whereRaw' : 'orWhereRaw';
        $q->$where("TO_CHAR(V_DASHBOARD_UTAMA_LAPORAN_KEUANGAN.created_at, 'yyyy') = $value");
      }
    })
    ->get();
  } else {
    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->get();
    // ->groupBy('ref_tahapan.nama')
  }


  foreach ($query as $data) {
    yield collect([
      'Nama Lengkap' => $data->nama,
      'Jenis Kelamin' => $data->gender,
      'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
      'NIK' => $data->nik,
      'No KK' => $data->kk,
      'Status KK' => $data->status_keluarga,
      'Alamat' => $data->alamat,
      'RT' => $data->no_rt,
      'RW' => $data->no_rw,
      'Kelurahan' => $data->kelurahan,
      'Kecamatan' => $data->kecamatan,
      'Kabupaten' => $data->kabupaten,
      'Ponsel' => $data->ponsel,
      'Email' => $data->email,
      'Pendidikan' => $data->pendidikan,
      'Pendamping' => $data->pendamping,
      'Kasatpel' => $data->kasatpel,
      'SKPD' => $data->skpd,
      'Kelompok Sasaran' => $data->kelompok_sasaran,
      'Tanggal Terdaftar' => $data->tgl_daftar,
      'Periode Terdaftar' => $data->periode,
    ]);
  }
}
// pelaporan keuangan End

// pemodalan Start
public function exportCaprealPesertaPemodalan(Request $request, $kode_skpd = '') {
  $hashids = new Hashids(base64_encode(config('app.name')), 5);
  $decode = $hashids->decodeHex($request->params);
  $params = collect(json_decode(pack("H*", $decode)));

  // $type = collect(explode(',', $params['type']));


  if($params['tahun']!='all')
    $years = collect(explode(',', $params['tahun']));
  else
    $years = 'all';

  if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');

  $profil = auth()->user()->profil;

  $query = \DB::connection(config('database.replica'))
  ->table('profil_peserta')
  ->select([
    'profil_peserta.nik',
    'profil_peserta.kk',
    'profil_peserta.tgl_lahir',
    \DB::raw("(CASE WHEN profil_peserta.jenis_kelamin = 1 THEN 'Laki-laki' ELSE 'Perempuan' END) as gender"),
    'profil_peserta.status_keluarga',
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
    'profil_pendamping.nama as pendamping',
    'profil_kasatpel.nama as kasatpel',
    'ref_skpd.nama as skpd',
    'ref_kelompok_sasaran.nama as kelompok_sasaran',
    'peserta_kelompok_sasaran.created_at as tgl_daftar',
    'peserta_kelompok_sasaran.periode'
  ])
  ->join('v_dashboard_utama_pemodalan', 'profil_peserta.id', '=', 'v_dashboard_utama_pemodalan.peserta_id')
  ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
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
  $query = $query->where('ref_kelompok_sasaran.active', 1);

  //dd(getQueries($query));

  if ($years != 'all') {
    $query = $query
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        // $where = $key == 0 ? 'whereRaw' : 'orWhereRaw';
        // $q->$where("TO_CHAR(peserta_pemodalan.created_at, 'yyyy') = $value");
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where('peserta_kelompok_sasaran.periode', $value);
        
      }
    })
    ->where('v_dashboard_utama_pemodalan.urutan', 7)
    ->get();
  } else {
    $query = $query
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('v_dashboard_utama_pemodalan.urutan', 7)
    ->get();
    // ->groupBy('ref_tahapan.nama')
  }
 // dd(getQueries($query));

  foreach ($query as $data) {
    yield collect([
      'Nama Lengkap' => $data->nama,
      'Jenis Kelamin' => $data->gender,
      'Tanggal Lahir' => Carbon::parse($data->tgl_lahir)->format('d-m-Y'),
      'NIK' => $data->nik,
      'No KK' => $data->kk,
      'Status KK' => $data->status_keluarga,
      'Alamat' => $data->alamat,
      'RT' => $data->no_rt,
      'RW' => $data->no_rw,
      'Kelurahan' => $data->kelurahan,
      'Kecamatan' => $data->kecamatan,
      'Kabupaten' => $data->kabupaten,
      'Ponsel' => $data->ponsel,
      'Email' => $data->email,
      'Pendidikan' => $data->pendidikan,
      'Pendamping' => $data->pendamping,
      'Kasatpel' => $data->kasatpel,
      'SKPD' => $data->skpd,
      'Kelompok Sasaran' => $data->kelompok_sasaran,
      'Tanggal Terdaftar' => $data->tgl_daftar,
      'Periode Terdaftar' => $data->periode,
    ]);
  }
}
// PEMODALAN END
// CAPAIAN REALISASI END

}
