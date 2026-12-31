<?php

namespace App\Http\Controllers\Backend\Tahapan;

use Gate;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaTahapan;
use App\Exceptions\GeneralException;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Backend\BackendController;
use App\Models\PesertaKelompokSasaran;
use App\Repositories\Contracts\PesertaTahapanRepository;

class RealisasiController extends BackendController
{
  protected $peserta_tahapan;

  public function __construct(PesertaTahapanRepository $peserta_tahapan)
  {
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function naikTahapan($peserta_tahapan)
  {
    $peserta_tahapan = PesertaTahapan::findBySlug($peserta_tahapan);
    $this->authorize('Input Aktifitas Tahapan Sendiri');

    if (!$peserta_tahapan) {
      throw new GeneralException('Tahapan yang anda maksud tidak ada!');
    }

    $updated = $peserta_tahapan->update(['selesai' => true]);
    return $updated ? ['status' => 'success', 'message' => 'Tahapan Peserta tersebut BERHASIL di update']
      : ['status' => 'error', 'message' => 'Tahapan Peserta tersebut GAGAL di update'];
  }

  public function ikutTahapan($pks, $tahapan)
  {
    $pks = PesertaKelompokSasaran::findBySlug($pks);
    if (!$pks) {
      abort(403,'Data Peserta yang anda maksud tidak ada!');
    }
    $tahapan = Tahapan::findBySlug($tahapan);
    if (!$tahapan) {
      abort(403,'Data Tahapan yang anda maksud tidak ada!');
    }
    $updated = PesertaTahapan::firstOrCreate([
      'peserta_id' => $pks->peserta_id,
      'peserta_kelompok_sasaran_id' => $pks->id,
      'tahapan_id' => $tahapan->id,
    ]);
    return $updated ? ['status' => 'success', 'message' => 'Peserta tersebut BERHASIL diikut tahapan yang dimaksud']
      : ['status' => 'error', 'message' => 'Peserta tersebut GAGAL ikut tahapan yang dimaksud'];
  }

  /**
   * daftar tahapan saat ini
   *
   * @return void
   */
  public function tahapan($peserta, $tahapan)
  {
    $peserta = ProfilPeserta::findBySlug($peserta);
    $tahapan = Tahapan::findBySlug($tahapan);
    if (!$tahapan) {
      throw new GeneralException('Tahapan yang anda maksud tidak ada!');
    }

    $pt = $peserta->tahapans()->where('tahapan_id', $tahapan->id)->orderBy('active', 'DESC')->orderBy('created_at', 'DESC')->get();
    return $pt;
  }

  public function aktifitas($peserta_tahapan)
  {
    $peserta_tahapan = PesertaTahapan::findBySlug($peserta_tahapan);
    if (!$peserta_tahapan) {
      throw new GeneralException('Tahapan yang anda maksud tidak ada!');
    }

    return $this->peserta_tahapan->realisasi($peserta_tahapan);
  }
}
