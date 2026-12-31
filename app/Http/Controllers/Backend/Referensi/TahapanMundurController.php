<?php

namespace App\Http\Controllers\Backend\Referensi;

use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaPelatihan;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\TahapanMundurRepository;
use App\Http\Resources\ProfilPesertaInfoTahapanMundurResource;

class TahapanMundurController extends BackendController
{
  /**
   * @var TahapanMundurRepository
   */
  protected $tahapan_mundurs;

  /**
   * Create a new controller instance.
   *
   * @param TahapanMundurRepository $tahapan_mundurs
   */
  public function __construct(TahapanMundurRepository $tahapan_mundurs)
  {
    $this->tahapan_mundurs = $tahapan_mundurs;
  }

  public function all()
  {
    return $this->tahapan_mundurs->select(['id', 'urutan', 'nama'])->actives()->orderBy('urutan', 'asc')->get();
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->tahapan_mundurs->select(['id', 'urutan', 'nama', 'keterangan', 'active'])->actives();
    return $query->orderBy('urutan', 'asc')->limit($limit)->get();
  }

  /**
   * Show the application dashboard.
   *
   * @param Request $request
   *
   * @throws \Exception
   *
   * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
   */
  public function search(Request $request)
  {
    $query = PesertaPelatihan::query()
      ->orderBy('peserta_pelatihan.id', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'urutan',
          'nama',
        ],
        [
          'Urutan',
          'Nama',
        ],
        'tahapan'
      );
    }

    return $requestSearchQuery->result([
      'peserta_pelatihan.id',
      'peserta_pelatihan.peserta_id'
    ]);
  }

  /**
   * @param Tahapan $tahapan_mundur
   *
   * @return Tahapan
   */
  public function show(Tahapan $tahapan_mundur)
  {
    return $tahapan_mundur;
  }

  public function tahap($urutan)
  {
    return $this->tahapan_mundurs->query()->where('urutan', decrypt_hashid($urutan))->first();
  }

  /**
   * @param StoreTahapanRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    if ($request->pelatihan_angkatan['id'] != null) {
      $tahapan_mundurs = $this->tahapan_mundurs->make([
        'pelatihan_id' => $request->pelatihan['id'],
        'pelatihan_angkatan_id' => $request->pelatihan_angkatan['id'],
        'jenis_tahapan' => $request->jenis_tahapan,
      ]);
    } else {
      $tahapan_mundurs = $this->tahapan_mundurs->make([
        'pelatihan_id' => $request->pelatihan['id'],
        'pelatihan_angkatan_id' => null,
        'jenis_tahapan' => $request->jenis_tahapan,
      ]);
    }

    $saved = $this->tahapan_mundurs->save($tahapan_mundurs, $request->input());

    if ($saved) {
      return response()->json([
        'status' => 'success',
        'message' => 'Tahapan Mundur BERHASIL disimpan!',
        'model' => $tahapan_mundurs
      ]);
    }
    return response()->json([
      'status' => 'error',
      'message' => 'Tahapan Mundur GAGAL disimpan!',
      'model' => null
    ]);
  }

  public function storebyPeserta(Request $request)
  {
    $user = optional(auth()->user()->profil)->nrk;
    $tahapan_mundurs = $this->tahapan_mundurs->make([
      'jenis_tahapan' => 'turun_tahapan',
      'created_by' => $user,
    ]);

    $saved = $this->tahapan_mundurs->savebyPeserta($tahapan_mundurs, $request->input());

    if ($saved) {
      return response()->json([
        'status' => 'success',
        'message' => 'Tahapan Mundur BERHASIL disimpan!',
        'model' => $tahapan_mundurs
      ]);
    }
    return response()->json([
      'status' => 'error',
      'message' => 'Tahapan Mundur GAGAL disimpan!',
      'model' => null
    ]);
  }

  /**
   * @param Tahapan              $tahapan
   * @param UpdateTahapanRequest $request
   *
   * @return mixed
   */
  public function update(Tahapan $tahapan_mundur, Request $request)
  {
    $this->authorize('Manage Referensi');

    $tahapan_mundur->fill(
      $request->only('urutan', 'nama')
    );

    $this->tahapan_mundurs->save($tahapan_mundur, $request->input());

    return $this->redirectResponse($request, 'Tahapan berhasil diupdate.');
  }

  /**
   * @param Tahapan    $tahapan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Tahapan $tahapan_mundur, Request $request)
  {
    $this->authorize('Manage Referensi');

    $this->tahapan_mundurs->destroy($tahapan_mundur);

    return $this->redirectResponse($request, 'Tahapan telah dihapus!');
  }

  public function activeToggle(Tahapan $tahapan_mundur)
  {
    $this->authorize('Manage Referensi');
    $tahapan_mundur->update(['active' => !$tahapan_mundur->active]);
  }

  public function up(Tahapan $tahapan_mundur, Tahapan $prev)
  {
    $this->authorize('Manage Referensi');
    $urutan = $tahapan_mundur->urutan;
    $tahapan_mundur->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down(Tahapan $tahapan_mundur, Tahapan $next)
  {
    $this->authorize('Manage Referensi');
    $urutan = $tahapan_mundur->urutan;
    $tahapan_mundur->update(['urutan' => $next->urutan]);
    $next->update(['urutan' => $urutan]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    // dd($request->input());
    $this->authorize('Manage Referensi');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->tahapan_mundurs->batchDestroy($ids);

        return $this->redirectResponse($request, 'Tahapan Mundur terpilih telah dihapus!');
        break;
      case 'activate':
        $this->tahapan_mundurs->batchActivate($ids);

        return $this->redirectResponse($request, 'Tahapan Mundur terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->tahapan_mundurs->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Tahapan Mundur terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function searchPesertaAll(Request $request)
  {
    $pa_id = $request->get('search_pelatihan_angkatan') ?? '';
    $search = $request->get('search') ?? '';

    $query = PesertaPelatihan::query()
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->where('peserta_pelatihan.pelatihan_angkatan_id', $pa_id);
    if ($search != '' && $pa_id != '') {
      $query->where(function ($q) use ($search) {
        $q->where("profil_peserta.nama", 'like', '%' . $search . '%')
          ->orWhere("profil_peserta.nik", 'like', '%' . $search . '%');
      });
    }
    $query->orderBy('peserta_pelatihan.id', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    return $requestSearchQuery->result([
      'peserta_pelatihan.id',
      'peserta_pelatihan.peserta_id',
      'peserta_pelatihan.status',
      'peserta_pelatihan.peserta_kelompok_sasaran_id',
    ]);
  }

  public function pesertaAll(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $query = ProfilPeserta::select([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.created_at',
    ]);

    //kita perlu mengetahui tahapan terakhir dari peserta pkt
    //pertama kita cari tahapan peserta terakhir
    //select peserta_kelompok_sasaran_id, max(tahapan_id) as tid from peserta_tahapan GROUP BY peserta_id
    $peserta_tahapan = \DB::table('peserta_tahapan')
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('max(tahapan_id) as tid')
      ])
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', function ($skpd) {
        $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      });

    if (!empty($kode_skpd) && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $peserta_tahapan = $peserta_tahapan->whereIn('ref_skpd.id', $skpd_ids);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_tahapan = $peserta_tahapan->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      $request->merge(['req_kasatpel_id' => $kasatpel_id]);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_tahapan = $peserta_tahapan->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      $request->merge(['req_pendamping_id' => $pendamping_id]);
    }

    $peserta_tahapan = $peserta_tahapan
      ->where('peserta_tahapan.status', '!=', 'persiapan')
      ->groupBy('peserta_tahapan.peserta_id');
    //berikutnya kita cari tahu tahapan terakhir itu apa
    $tahapan_terakhir = \DB::table('ref_tahapan')
      ->joinSub($peserta_tahapan, 'pt', function ($join) {
        $join->on('pt.tid', '=', 'ref_tahapan.id');
      })
      ->where('active', true);

    //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
    $query = $query->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
      })
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'tahapan.peserta_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', function ($skpd) {
        $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      });

    if (!empty($kode_skpd) && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $peserta_tahapan = $peserta_tahapan->whereIn('ref_skpd.id', $skpd_ids);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    $query = $query->groupBy([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.created_at',
    ]);

    $cache_key = ProfilPeserta::CACHE_TAG . '-alltahmun-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaPelatihan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'tahapan.nama',
      ]);

      $result = $requestSearchQuery->result([]);
      return ProfilPesertaInfoTahapanMundurResource::collection($result);
    });
    return $data;
  }
}
