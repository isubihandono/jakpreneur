<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\ProfilPeserta;
use App\Models\PesertaIndikator;
use App\Models\PesertaKelompokSasaran;
use Illuminate\Database\Query\Builder;
use App\Http\Resources\ProfilUsahaResource;
use App\Http\Controllers\Backend\BackendController;
use App\Models\PesertaProfilUsaha;

/**
 * Class EloquentPesertaPraPktRepository.
 */
class DashboardIndikatorExportRepository extends BackendController
{
  public function exportQuery($tahun, $kode_skpd) {
    $peserta_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      \DB::raw('profil_peserta.id as id'),
      'profil_peserta.nik',
      'profil_peserta.nama',
      // 'ref_skpd.id as id_skpd',
      // 'ref_skpd.nama as skpd',
      \DB::raw("TO_CHAR(TO_DATE(peserta_indikators.tanggal_input),'yyyy-mm') as bulan"),
      'peserta_indikators.nilai as total',
      'peserta_kelompok_sasaran.periode',
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    // ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    // ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    // ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->leftJoin('peserta_indikators', function ($skpd) use ($tahun) {
      $skpd->on('peserta_indikators.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->where('peserta_indikators.is_validated', 1);
      if($tahun) {
        $skpd = $skpd->where(\DB::raw("TO_CHAR(TO_DATE(peserta_indikators.tanggal_input),'yyyy')"), $tahun);
      }
    });
    // ->where('ref_skpd.active', true)
    if($tahun) {
      $peserta_skpd = $peserta_skpd->where('peserta_kelompok_sasaran.periode', $tahun);
    }
    $peserta_skpd = $peserta_skpd->where('ref_kelompok_sasaran.active', 1)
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
    ->get();

    $indikator = $peserta_skpd->map(function ($peserta) {
      return [
        'id' => (int) $peserta->id,
        'nik' => $peserta->nik,
        'nama' => $peserta->nama,
        'periode' => $peserta->periode,
        'bulan' => $peserta->bulan,
        'total' => (int) $peserta->total,
      ];
    });

    return $indikator;
  }

  public function exportIndikatorCustom($params) {
    $tahun = $params->tahun;
    $kode_skpd = $params->kode_skpd;
    $jenis_indikator = $params->jenis_indikator;

    $indikator = $this->exportQuery($tahun, $kode_skpd, $jenis_indikator);
    $unik = $indikator->unique('id');

    $result = [];
    $unik->each(function ($item) use ($indikator, &$result, $tahun) {
      $unik = $indikator->where('id',  $item['id']);

      $jumlah_karyawan = $this->sumTkAset($item['id'], 'tenaga_kerja', 'sum');
      $jumlah_aset = $this->sumTkAset($item['id'], 'aset', 'count');
      $nilai_aset = $this->sumTkAset($item['id'], 'aset', 'sum');
      $profilUsaha = $this->getProfilUsaha($item['id']);
      $id = $item['id'];

      $result[$id]['nik'] = $item['nik'];
      $result[$id]['nama'] = $item['nama'];
      $result[$id]['periode'] = (int) $item['periode'];
      $result[$id]['karyawan'] = $jumlah_karyawan;
      $result[$id]['jumlah_aset'] = $jumlah_aset;
      $result[$id]['nilai_aset'] = $nilai_aset;

      $result[$id]['nama_usaha'] = $profilUsaha->nama_usaha;
      $result[$id]['jenis_usaha'] = $profilUsaha->jenis_usaha ? $profilUsaha->jenisUsaha()->first()->nama : null;
      $result[$id]['provinsi'] = $this->getAlamat($profilUsaha, 'provinsi');
      $result[$id]['kabupaten'] = $this->getAlamat($profilUsaha, 'kabupaten');
      $result[$id]['kecamatan'] = $this->getAlamat($profilUsaha, 'kecamatan');
      $result[$id]['kelurahan'] = $this->getAlamat($profilUsaha, 'kelurahan');
      $result[$id]['bantuan'] = $profilUsaha->bantuan ? implode(', ',$profilUsaha->bantuan->pluck('nama')->toArray()) : null;
      $result[$id]['bantuan_desc'] = $profilUsaha->bantuan_desc;

      $bulan = collect(array_reduce(range(1, 12), function ($res, $m) use ($tahun, $unik) {
        $month = str_pad($m, 2, "0", STR_PAD_LEFT);
        $where = $unik->where('bulan', $tahun . '-' . $month)->first();
        $monthText = strtolower(strftime("%B", mktime(0, 0, 0, $month, 10)));
        $res[$monthText] = $where ? $where['total'] : 0;
        return $res;
      }));
      foreach ($bulan as $key => $value) {
        $result[$id][$key] = $value;
      }
    });

    // return collect($result)->values();
    foreach (collect($result)->values() as $data) {
      yield collect([
        'NIK' => $data['nik'],
        'Nama Lengkap' => $data['nama'],
        'Nama Usaha' => $data['nama_usaha'],
        'Jenis Usaha' => $data['jenis_usaha'],
        'Periode' => $data['periode'],
        'Karyawan' => $data['karyawan'],
        'Jumlah Aset' => $data['jumlah_aset'],
        'Nilai Aset' => $data['nilai_aset'],
        'Provinsi' => $data['provinsi'],
        'Kabupaten' => $data['kabupaten'],
        'Kecamatan' => $data['kecamatan'],
        'Kelurahan' => $data['kelurahan'],
        'Bantuan' => $data['bantuan'],
        'Bantuan Desc' => $data['bantuan_desc'],
        'Januari' => $data['january'],
        "Februari" => $data['february'],
        "Maret" => $data['march'],
        "April" => $data['april'],
        "Mei" => $data['may'],
        "Juni" => $data['june'],
        "Juli" => $data['july'],
        "Agustus" => $data['august'],
        "September" => $data['september'],
        "Oktober" => $data['october'],
        "November" => $data['november'],
        "Desember" => $data['december'],
      ]);
    }
  }

  public function getAlamat($usaha, $type) {
    return $usaha->alamat_rumah == '1' ? $usaha->pesertas->$type : ($usaha->$type()->first() ? $usaha->$type()->first()->nama : $usaha->$type.'_id');
  }

  public function sumTkAset($id, $indikator, $type) {
    $tk = \DB::connection(config('database.replica'))
    ->table('peserta_indikators')
    ->select(['peserta_indikators.nilai'])
    ->where('peserta_indikators.peserta_id', $id)
    ->where('peserta_indikators.jenis_indikator', $indikator)
    ->where('peserta_indikators.is_validated', 1);

    if($type == 'sum') {
      $tk = $tk->sum('nilai');
    }
    else if($type == 'count') {
      $tk = $tk->count();
    }
    return (int) $tk;
  }

  public function getProfilUsaha($id) {
    $result = PesertaProfilUsaha::where('peserta_profil_usaha.peserta_id', $id)
    ->latest('id')
    ->first();

    // $res = new ProfilUsahaResource($result);
    return $result;
  }
}
