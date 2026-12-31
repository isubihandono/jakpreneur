<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\RefKbli;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\RefKbliRepository;

class RefKbliController extends BackendController
{
  /**
   * @var RefKbliRepository
   */
  protected $refKbli;

  /**
   * Create a new controller instance.
   *
   * @param RefKbliRepository $refKbli
   */
  public function __construct(RefKbliRepository $refKbli)
  {
    $this->refKbli = $refKbli;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-jenus-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([RefKbli::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      return $this->refKbli->select(['id', 'kategori', 'kode', 'digit', 'judul', 'deskripsi', 'created_at', 'updated_at'])
        ->orderBy('created_at')->get();
    });

    return $data;
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('search');
    $cari = $this->refKbli
      ->select(['id', 'kategori', 'kode', 'digit', 'judul', 'deskripsi', 'created_at', 'updated_at'])
      ->whereRaw("(LOWER(judul) LIKE '%" . strtolower($query) . "%' OR LOWER(deskripsi) LIKE '%" . strtolower($query) . "%')");

    return response()->json($cari->paginate());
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
    $query = $this->refKbli->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'kode',
          'judul',
          'deskripsi'
        ],
        [
          'Kode',
          'Judul',
          'Deskripsi'
        ],
        'refkbli'
      );
    }
    return $requestSearchQuery->result([
      'id',
      'kategori',
      'kode',
      'digit',
      'judul',
      'deskripsi',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param RefKbli $refKbli
   *
   * @return RefKbli
   */
  public function show(RefKbli $refKbli)
  {
    return $refKbli;
  }

  public function edit(RefKbli $refKbli, $id)
  {
    $refKblis = $refKbli->find($id);
    if (empty($refKblis)) {
      return response()->json(['message' => 'Data tidak ditemukan'], 404);
    } else {
      $refKblis->kategori = str_replace(" ", "", $refKblis->kategori);
      $refKblis->kode = str_replace(" ", "", $refKblis->kode);
      $refKblis->digit = $refKblis->digit;
      $refKblis->judul = $refKblis->judul;
      $refKblis->deskripsi = $refKblis->deskripsi;
      $refKblis->id = $refKblis->id;

      return response()->json($refKblis);
    }
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $refKbli = $this->refKbli->make(
      $request->only(
        'kategori',
        'kode',
        'digit',
        'judul',
        'deskripsi'
      )
    );

    $this->refKbli->save($refKbli, $request->input());

    return $this->redirectResponse($request, 'KBLI berhasil disimpan.');
  }

  /**
   * @param RefKbli              $refKbli
   * @param UpdateRefKbliRequest $request
   *
   * @return mixed
   */
  public function update(RefKbli $refKbli, Request $request)
  {
    $this->authorize('Manage Referensi');

    $refKbli = $this->refKbli->make(
      $request->only(
        'kategori',
        'kode',
        'digit',
        'judul',
        'deskripsi'
      )
    );
    RefKbli::where('id', $request->id)->update([
      'kategori' => $refKbli->kategori,
      'kode' => $refKbli->kode,
      'digit' => $refKbli->digit,
      'judul' => $refKbli->judul,
      'deskripsi' => $refKbli->deskripsi,
    ]);

    return $this->redirectResponse($request, 'KBLI berhasil diupdate.');
  }

  /**
   * @param RefKbli    $refKbli
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(RefKbli $refKbli, Request $request)
  {
    $this->authorize('Manage Referensi');

    $this->refKbli->destroy($refKbli, $request->input());

    return $this->redirectResponse($request, 'KBLI telah dihapus!');
  }

  public function activeToggle(RefKbli $refKbli)
  {
    $this->authorize('Manage Referensi');
    $refKbli->update(['active' => !$refKbli->active]);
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

        $this->refKbli->batchDestroy($ids);

        return $this->redirectResponse($request, 'KBLI terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Referensi');

        $this->refKbli->batchActivate($ids);

        return $this->redirectResponse($request, 'KBLI terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Referensi');

        $this->refKbli->batchDeactivate($ids);

        return $this->redirectResponse($request, 'KBLI terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
