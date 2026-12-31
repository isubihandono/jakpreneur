<?php

namespace App\Repositories;

use App\Http\Controllers\Backend\BackendController;
use App\Models\PasarJaya;
use App\Models\PesertaProfilUsaha;

/**
 * Class EloquentPesertaPraPktRepository.
 */
class DashboardCloseLoopExportRepository extends BackendController
{
  public function exportQuery($tahun, $kode_skpd)
  {
    $closeloop_skpd = \DB::connection(config('database.replica'))->table('pasarjaya_cl')
    ->select([
      \DB::raw('pasarjaya_cl.id as id'),
      'pasarjaya_cl.ktp',
      'pasarjaya_cl.nama_anggota',
      'ref_skpd.id as id_skpd',
      'ref_skpd.nama as skpd',
      'pasarjaya_cl.bulan as bulan',
      \DB::raw('sum(pasarjaya_cl.cash + pasarjaya.debit) total'),

    ])
      ->join('profil_peserta', 'profil_peserta.nik', '=', 'pasarjaya_cl.ktp')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->leftJoin('pasarjaya_cl', function ($skpd) use ($tahun) {
        $skpd->on('pasarjaya.ktp', '=', 'profil_peserta.nik')
        ->where('profil_peserta.active', 1);
        if ($tahun) {
          $skpd = $skpd->where(\DB::raw("pasarjaya_cl.tahun"), $tahun);
        }
      });
    // ->where('ref_skpd.active', true)
    if ($tahun) {
      $closeloop_skpd = $closeloop_skpd->where('peserta_kelompok_sasaran.periode', $tahun);
    }
    $closeloop_skpd = $closeloop_skpd->where('ref_kelompok_sasaran.active', 1)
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

    $closeloop_skpd = $closeloop_skpd
      ->get();

    $closeloop = $closeloop_skpd->map(function ($peserta_closeloop) {
      return [
        'id' => (int) $peserta_closeloop->id,
        'nik' => $peserta_closeloop->nik,
        'nama' => $peserta_closeloop->nama,
        'periode' => $peserta_closeloop->periode,
        'bulan' => $peserta_closeloop->bulan,
        'total' => (int) $peserta_closeloop->total,
      ];
    });

    return $closeloop;
  }


}
