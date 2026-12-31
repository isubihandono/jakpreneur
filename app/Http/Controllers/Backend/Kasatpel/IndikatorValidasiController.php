<?php

namespace App\Http\Controllers\Backend\Kasatpel;

use Illuminate\Http\Request;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;
use App\Models\PesertaIndikator;
use App\Models\PesertaPelatihan;
use App\Utils\RequestSearchQuery;
use App\Models\PesertaIndikatorPra;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaIndikatorValidasiResource;
use App\Repositories\Contracts\IndikatorValidasiRepository;

class IndikatorValidasiController extends BackendController
{
  protected $repo;

  public function __construct(IndikatorValidasiRepository $repo)
  {
    $this->repo = $repo;
  }

  public function list(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;

    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $query = PesertaIndikator::query()
      ->select([
        'peserta_indikators.peserta_id',
        'profil_peserta.nama',
        \DB::raw('SUM(CASE WHEN is_validated IS NULL THEN 1 ELSE 0 END) as not_validated')
      ])
      ->leftJoin('profil_peserta', 'profil_peserta.id', '=', 'peserta_indikators.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->join('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id');

    if ($skpd_id) {
      $query = $query->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
      $request->merge(['req_skpd_id' => $skpd_id]);

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
          $request->merge(['req_skpd_ids' => $skpd_ids]);
        }
      }
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      $request->merge(['req_kasatpel_id' => $kasatpel_id]);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      $request->merge(['req_pendamping_id' => $pendamping_id]);
    }

    $query = $query->groupBy([
      'peserta_indikators.peserta_id',
      'profil_peserta.nama',
    ]);

    $cache_key = PesertaIndikator::CACHE_TAG . '-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaIndikator::CACHE_TAG, PesertaPelatihan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nik',
        'profil_peserta.nama',
        'peserta_indikators.peserta_id',
        'peserta_indikators.jenis_indikator',
        'peserta_indikators.jenis_input',
        'peserta_indikators.catatan_validasi',
      ]);

      $result = $requestSearchQuery->result([]);
      return PesertaIndikatorValidasiResource::collection($result);

    });
    return $data;
  }

  public function listPra(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = $skpd->kode;
    $skpd = \DB::table('ref_skpd')
      ->select([
        'id',
        'kode',
        'nama',
        \DB::raw('CONCAT(LEFT(ref_skpd.kode,5),"000") as kode_induk'),
      ])
      ->where('active', true)
      ->where('is_skpd', true);

    $query = PesertaIndikatorPra::query()
      ->join('peserta_pra_pkt', 'peserta_pra_pkt.id', '=', 'peserta_indikator_pra.peserta_id')
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd');

    if (auth()->user()->isKasatpel()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd, true, true);
      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      $request->merge(['req_skpd_ids' => $skpd_ids]);
    }

    $query = $query->groupBy('peserta_indikator_pra.peserta_id');

    $cache_key = PesertaIndikatorPra::CACHE_TAG . '-listpra-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaIndikatorPra::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_indikator_pra.peserta_id',
        'peserta_indikator_pra.jenis_indikator',
        'peserta_indikator_pra.jenis_input',
        'peserta_indikator_pra.catatan_validasi',
      ]);

      return $requestSearchQuery->result([
        'peserta_indikator_pra.peserta_id',
      ]);
    });
    return $data;
  }

  public function listDetail(Request $request)
  {
    $indikator = $request->is_pkt ? new PesertaIndikator() : new PesertaIndikatorPra();
    $peserta = $request->is_pkt ? ProfilPeserta::findBySlug($request->peserta) : PesertaPraPkt::findBySlug($request->peserta);
    $tabel = $request->is_pkt ? 'peserta_indikators' : 'peserta_indikator_pra';

    $query = $indikator->query()->with('peserta');
    if ($request->is_pkt) {
      $query = $query->leftJoin('profil_peserta', 'profil_peserta.id', '=', 'peserta_indikators.peserta_id')
        ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', $tabel . '.peserta_id')
        ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->join('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id');
    } else {
      $query = $query->join('peserta_pra_pkt', 'peserta_pra_pkt.id', '=', $tabel . '.peserta_id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', $tabel . '.created_by')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id');
    }
    $query = $query->where($tabel . '.peserta_id', $peserta->id);

    // if ($skpd_id) {
    //   $query = $query->where("ref_pelatihan.skpd_id", $skpd_id);
    // }

    if (auth()->user()->isKasatpel() && $request->is_pkt){
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      $request->merge(['req_kasatpel_id' => $kasatpel_id]);
    }

    $query = $query->orderBy($tabel . '.jenis_indikator', 'asc')
      ->orderBy($tabel . '.created_at', 'desc');

    $cache_key = PesertaIndikatorPra::CACHE_TAG . '-listivdetail-' . md5(json_encode($request->all()));
    $tags = [PesertaIndikatorPra::CACHE_TAG, PesertaPraPkt::CACHE_TAG];
    if ($request->is_pkt) {
      $cache_key = PesertaIndikator::CACHE_TAG . '-listivdetail-' . md5(json_encode($request->all()));
      $tags = [PesertaIndikator::CACHE_TAG, ProfilPeserta::CACHE_TAG];
    }
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $query, $tabel) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        $tabel . '.peserta_id',
        $tabel . '.jenis_indikator',
        $tabel . '.jenis_input',
        $tabel . '.catatan_validasi',
      ]);

      return $requestSearchQuery->result([
        $tabel . '.*',
      ]);
    });
    return $data;
  }

  public function validasi(Request $request)
  {
    $this->authorize('Manage Indikator Kasatpel');
    if (empty($request->indikator)) {
      return $this->redirectResponse($request, 'Validasi gagal, harap pilih indikator yang akan di validasi!', 'error');
    }

    $ps_indikator = $request->is_pkt ? new PesertaIndikator() : new PesertaIndikatorPra();
    $peserta_indikator = $ps_indikator->whereIn('id', $request->indikator)->get();

    $input = [
      'is_validated' => $request->status,
      'catatan_validasi' => $request->catatan_validasi,
      'updated_by' => auth()->user()->id,
      'tgl_validasi' => date('Y-m-d H:i:s'),
      'validated_by' => auth()->user()->id,
    ];

    try {
      $peserta_indikator->map(function ($indikator) use ($input, $request) {
        if ($indikator->is_validated != 1) {
          if ($request->is_pkt) {
            $this->repo->validasi($indikator, $input);
          } else {
            $this->repo->validasiPra($indikator, $input);
          }
        }
      });
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Validasi gagal!', 'error');
    }

    return $this->redirectResponse($request, 'Peserta indikator berhasil di validasi!');
  }

  public function cancel(Request $request)
  {
    $this->authorize('Manage Indikator Kasatpel');
    if(empty($request->indikator)){
      return $this->redirectResponse($request, 'Validasi gagal, harap pilih indikator yang akan di validasi!','error');
    }

    $ps_indikator = $request->is_pkt ? new PesertaIndikator() : new PesertaIndikatorPra();
    $peserta_indikator = $ps_indikator->whereIn('id', $request->indikator)->get();

    $input = [
      'is_validated' => $request->status,
      'catatan_validasi' => $request->catatan_validasi,
      'updated_by' => auth()->user()->id,
      'tgl_validasi' => date('Y-m-d H:i:s'),
      'validated_by' => auth()->user()->id,
    ];

    try {
      $peserta_indikator->map(function($indikator) use ($input, $request){
        if ($request->is_pkt) {
          $this->repo->validasi($indikator, $input);
        }
        else {
          $this->repo->validasiPra($indikator, $input);
        }
      });
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Pembatalan validasi gagal!','error');
    }

    return $this->redirectResponse($request, 'Validasi berhasil dibatalkan!');
  }

}
