<?php

namespace App\Http\Controllers\Backend\Referensi;

use Carbon\Carbon;
use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Http\Resources\SkpdResource;
use App\Http\Resources\SkpdMinResource;
use App\Repositories\Contracts\SkpdRepository;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\ApiSkpdResource;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx\Rels;

class SkpdController extends BackendController
{
  /**
   * @var SkpdRepository
   */
  protected $skpds;

  /**
   * Create a new controller instance.
   *
   * @param SkpdRepository $skpds
   */
  public function __construct(SkpdRepository $skpds)
  {
    $this->skpds = $skpds;
  }

  public function indexActive()
  {
    return $this->skpds->select([
      'id',
      'kode',
      'nama',
      'alamat',
      'kepala_nama',
      'kepala_nip',
      'is_skpd',
      'is_ukpd',
      'is_uke',
      'wilayah',
      'bidang',
      'komisi',
      'description',
      'program',
    ])->actives()->orderBy('kode', 'asc')->get();
  }

  public function all()
  {
    return $this->skpds->select(['id', 'kode', 'nama'])->actives()->orderBy('kode', 'asc')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->skpds
      ->select(['id', 'kode', 'nama'])
      ->actives()
      ->where(function ($q) use ($query) {
        $q->where("kode", 'like', "%$query%")
          ->orWhere("nama", 'like', "%$query%");
      });

    return [
      'items' => $cari->get(),
    ];
  }

  public function searchNonDisnaker(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->skpds->query()
      ->select([
        'nama',
        'akronim',
        'description',
        'program',
        'tahun_aktif',
      ])
      ->actives()
      ->disnaker()
      ->where(function ($q) use ($query) {
        $q->where("kode", 'like', "%$query%")
          ->orWhere("nama", 'like', "%$query%");
      });

    return [
      'items' => $cari->get(),
    ];
  }

  public function skpdSearch(Request $request)
  {
    $query = $request->get('q');

    return [
      'items' => $this->skpds->select(['id', 'kode', 'nama'])->actives()
        ->where("nama", 'like', "%$query%")->get(),
    ];
  }

  public function searchGroup(Request $request)
  {
    $year = Carbon::now()->format('Y');
    $select = ['id', 'id_induk', 'kode', 'nama', 'description', 'tahun_aktif', 'akronim', \DB::raw("'skpd' AS type")];
    $query = $this->skpds->select($select)
    ->where('id_induk', 0)
    ->where('tahun_aktif', $year)->actives()
    ->orWhereHas('sudinSkpd',function($q) use ($select, $year) {
      return $q->select($select)->where('tahun_aktif', $year)
      ->actives();
    })
    // ->with(['sudinSkpd' => function ($q) use ($select) {
    //   return $q->select($select)->organizer();
    // }])
    ->orderBy('kode', 'ASC')
    ->get();

    return [
      // 'items' => $query,
      'items' => SkpdMinResource::collection($query),
    ];
  }

  public function searchSkpd($skpd, Request $request)
  {
    $find = Skpd::findBySlug($skpd);
    if (!$find) abort(403, 'Skpd tidak ditemukan!');

    $year = Carbon::now()->format('Y');
    $select = ['id', 'id_induk', 'kode', 'nama', 'description', 'tahun_aktif', 'akronim'];
    $query = $this->skpds->select($select)
    ->with(['sudinSkpd' => function($q) use ($select) {
      return $q->select($select)->whereNotNull('id_induk')->actives();
    }])
    ->where('id', $find->id);
    if(!$request->sudin) {
      $query = $query->where('id_induk', 0);
    }
    $query = $query->where('tahun_aktif', $year)
    ->orderBy('kode', 'ASC')
    ->first();

    return [
      'items' => $query,
    ];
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
    $query = $this->skpds->query()->orderBy('tahun_aktif', 'DESC')->orderBy('kode', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'kode',
      'nama',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'kode',
          'nama',
        ],
        [
          'Kode Unit',
          'Nama',
        ],
        'skpd'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'kode',
      'nama',
      'akronim',
      'alamat',
      'is_skpd',
      'is_ukpd',
      'is_uke',
      'wilayah',
      'bidang',
      'komisi',
      'kepala_nama',
      'kepala_nip',
      'active',
      'description',
      'program',
      'tahun_aktif',
      'created_at',
    ]);
  }

  public function searchActive(Request $request)
  {
    $year = Carbon::now()->format('Y');
    $query = $this->skpds->query()
      ->actives()
      ->whereNotNull('id_induk')
      ->where('tahun_aktif', $year)
      ->orderBy('kode', 'ASC');


    if ($request->get('exportData')) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'kode',
        'nama',
      ]);

      return $requestSearchQuery->export(
        [
          'kode',
          'nama',
        ],
        [
          'Kode Unit',
          'Nama',
        ],
        'skpd'
      );
    }

    // return $requestSearchQuery->result([
    //   'id',
    //   'kode',
    //   'nama',
    //   'alamat',
    //   'is_skpd',
    //   'is_ukpd',
    //   'is_uke',
    //   'wilayah',
    //   'bidang',
    //   'komisi',
    //   'kepala_nama',
    //   'kepala_nip',
    //   'active',
    //   'description',
    //   'program',
    //   'created_at',
    // ]);

    if ($request->raw) {
      $query = $query->get();
      return [
        'data' => $query
      ];
    } else {
      $cache_key = Skpd::CACHE_TAG . md5(json_encode($request->all()));
      $cache_time = config('cache.timeout', 60 * 24 * 7);
      $data = cache()->tags([Skpd::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
        $requestSearchQuery = new RequestSearchQuery($request, $query, [
          'id',
          'kode',
          'nama',
          'alamat',
          'is_skpd',
          'is_ukpd',
          'is_uke',
          'wilayah',
          'bidang',
          'komisi',
          'kepala_nama',
          'kepala_nip',
          'active',
          'description',
          'program',
          'created_at',
        ]);
        $result = $requestSearchQuery->result();
        return ApiSkpdResource::collection($result);
      });
      return $data;
    }

  }

  /**
   * @param Skpd $skpd
   *
   * @return Skpd
   */
  public function show(Skpd $skpd)
  {
    return $skpd;
  }

  /**
   * @param StoreSkpdRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $skpd = $this->skpds->make(
      $request->only(
        'kode',
        'nama',
        'akronim',
        'is_skpd',
        'is_ukpd',
        'is_uke',
        'wilayah',
        'bidang',
        'komisi',
        'alamat',
        'kepala_nama',
        'kepala_nip',
        'description',
        'program'
      )
    );

    $this->skpds->save($skpd, $request->input());

    return $this->redirectResponse($request, 'Skpd berhasil disimpan.');
  }

  /**
   * @param Skpd              $skpd
   * @param UpdateSkpdRequest $request
   *
   * @return mixed
   */
  public function update(Skpd $skpd, Request $request)
  {
    $this->authorize('Manage Referensi');

    $skpd->fill(
      $request->only(
        'kode',
        'nama',
        'akronim',
        'is_skpd',
        'is_ukpd',
        'is_uke',
        'wilayah',
        'bidang',
        'komisi',
        'alamat',
        'kepala_nama',
        'kepala_nip',
        'description',
        'program'
      )
    );

    $this->skpds->save($skpd, $request->input());

    return $this->redirectResponse($request, 'Skpd berhasil diupdate.');
  }

  /**
   * @param Skpd    $skpd
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Skpd $skpd, Request $request)
  {
    $this->authorize('Manage Referensi');

    $this->skpds->destroy($skpd);

    return $this->redirectResponse($request, 'Skpd telah dihapus!');
  }

  public function activeToggle(Skpd $skpd)
  {
    $this->authorize('Manage Referensi');
    $skpd->update(['active' => !$skpd->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->authorize('Manage Referensi');

        $this->skpds->batchDestroy($ids);

        return $this->redirectResponse($request, 'Skpd terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Referensi');

        $this->skpds->batchActivate($ids);

        return $this->redirectResponse($request, 'Skpd terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Referensi');

        $this->skpds->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Skpd terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  function checkSKPD(Request $request) {
    $skpd = Skpd::select('kode', 'nama')->where('kode', $request->skpd);
    return [
      'items' => $skpd->first(),
    ];
  }

  public function searchNew(Request $request)
  {
    $year = Carbon::now()->format('Y');
    if(!$request->has('skpd')) {
      $query = $this->skpds->query()->actives()
      ->whereNotNull('id_induk')
      ->where('tahun_aktif', $year)
      ->orderBy('kode', 'ASC');
    }
    else {
      $baru = $this->skpds->query()
      ->where('kode_lama', 'like', '%'.$request->skpd.'%')
      ->where('tahun_aktif', $year)->first();

      $query = $this->skpds->query()
      ->actives()
      ->where(function($q) use ($baru){
        $q->where('id', $baru->id)
        ->orWhere('id_induk', $baru->id);
      })
      ->whereNotNull('id_induk')
      ->where('tahun_aktif', $year)
      ->orderBy('kode', 'ASC');
    }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'kode',
      'nama',
    ]);

    return $requestSearchQuery->result([
      'id',
      'kode',
      'nama',
      'alamat',
      'is_skpd',
      'is_ukpd',
      'is_uke',
      'wilayah',
      'bidang',
      'komisi',
      'kepala_nama',
      'kepala_nip',
      'active',
      'description',
      'program',
      'created_at',
    ]);
  }
}
