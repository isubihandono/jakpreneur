<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\JenisUsaha;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\JenisUsahaRepository;

class JenisUsahaController extends BackendController
{
  /**
   * @var JenisUsahaRepository
   */
  protected $jenis_usaha;

  /**
   * Create a new controller instance.
   *
   * @param JenisUsahaRepository $jenis_usaha
   */
  public function __construct(JenisUsahaRepository $jenis_usaha)
  {
    $this->jenis_usaha = $jenis_usaha;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-jenus-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([JenisUsaha::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      return $this->jenis_usaha->select(['id', 'nama', 'keterangan', \DB::raw("'category' AS type")])->actives()->orderBy('created_at')->get();
    });

    return $data;
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->jenis_usaha
      ->select(['id', 'nama', 'keterangan'])
      ->actives()
      ->where("nama", 'like', "%$query%");

    return [
      'items' => $cari->get(),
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
    $query = $this->jenis_usaha->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama',
          'keterangan',
        ],
        [
          'Nama Jenis Usaha',
          'Keterangan',
        ],
        'jenis_usaha'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'nama',
      'keterangan',
      'active',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param JenisUsaha $jenis_usaha
   *
   * @return JenisUsaha
   */
  public function show(JenisUsaha $jenis_usaha)
  {
    return $jenis_usaha;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Content');

    $jenis_usaha = $this->jenis_usaha->make(
      $request->only(
        'nama',
        'keterangan'
      )
    );

    $this->jenis_usaha->save($jenis_usaha, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Jenis Usaha berhasil disimpan.');
  }

  /**
   * @param JenisUsaha              $jenis_usaha
   * @param UpdateJenisUsahaRequest $request
   *
   * @return mixed
   */
  public function update(JenisUsaha $jenis_usaha, Request $request)
  {
    $this->authorize('Manage Content');
    $jenis_usaha->fill(
      $request->only(
        'nama',
        'keterangan'
      )
    );

    $this->jenis_usaha->save($jenis_usaha, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Jenis Usaha berhasil diupdate.');
  }

  /**
   * @param JenisUsaha    $jenis_usaha
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(JenisUsaha $jenis_usaha, Request $request)
  {
    $this->authorize('Manage Content');

    $this->jenis_usaha->destroy($jenis_usaha);

    return $this->redirectResponse($request, 'Jenis Usaha telah dihapus!');
  }

  public function activeToggle(JenisUsaha $jenis_usaha)
  {
    $this->authorize('Manage Content');
    $jenis_usaha->update(['active' => !$jenis_usaha->active]);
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
        $this->authorize('Manage Content');

        $this->jenis_usaha->batchDestroy($ids);

        return $this->redirectResponse($request, 'Jenis Usaha terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Content');

        $this->jenis_usaha->batchActivate($ids);

        return $this->redirectResponse($request, 'Jenis Usaha terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Content');

        $this->jenis_usaha->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Jenis Usaha terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
