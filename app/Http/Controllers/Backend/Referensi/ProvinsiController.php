<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Provinsi;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\ProvinsiRepository;

class ProvinsiController extends BackendController
{
  /**
   * @var ProvinsiRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param ProvinsiRepository $repo
   */
  public function __construct(ProvinsiRepository $repo)
  {
    $this->repo = $repo;
  }

  public function all(Request $request)
  {
    return $this->repo->select(['id', 'nama'])->orderBy('nama','asc')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->repo
      ->select(['id', 'nama'])
      ->when($request->has('notDki') && $request->notDki == true, function($q){
        $q->where('id', '!=', '31');
      })
      ->WhereRaw(
        "UPPER(nama) like " . "'%" . strtoupper($query) . "%'"
      );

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
    $query = $this->repo->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'id',
          'nama',
        ],
        [
          'ID',
          'Nama',
        ],
        'repo'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'nama',
    ]);
  }

  /**
   * @param Provinsi $repo
   *
   * @return Provinsi
   */
  public function show(Provinsi $repo)
  {
    return $repo;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $repo = $this->repo->make([
      'id' => $request->id,
      'nama' => $request->nama
    ]);

    $saved = $this->repo->save($repo, $request->input());

    return $saved ? $this->redirectResponse($request, 'Data BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Data GAGAL disimpan!', 'error');
  }

  /**
   * @param Provinsi              $repo
   * @param UpdateProvinsiRequest $request
   *
   * @return mixed
   */
  public function update(Provinsi $repo, Request $request)
  {
    $this->authorize('Manage Referensi');
    $repo->fill([
      'id' => $request->id,
      'nama' => $request->nama,
    ]);

    $saved = $this->repo->save($repo, $request->input());

    return $saved ? $this->redirectResponse($request, 'Data BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Data GAGAL diupdate!', 'error');
  }

  /**
   * @param Provinsi    $repo
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Provinsi $repo, Request $request)
  {
    $this->authorize('Manage Content');

    try {
      $this->repo->destroy($repo);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Data tersebut tidak bisa dihapus! Jika Data tersebut telah digunakan untuk pemberkasan maka tidak bisa dihapus.','error');
    }


    return $this->redirectResponse($request, 'Data telah dihapus!');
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

        $this->repo->batchDestroy($ids);

        return $this->redirectResponse($request, 'Data terpilih telah dihapus!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
