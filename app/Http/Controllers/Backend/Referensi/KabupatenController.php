<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Kabupaten;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\KabupatenRepository;

class KabupatenController extends BackendController
{
  /**
   * @var KabupatenRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param KabupatenRepository $repo
   */
  public function __construct(KabupatenRepository $repo)
  {
    $this->repo = $repo;
  }

  public function all($prov=null, Request $request)
  {
    $query = $this->repo->select(['id','provinsi_id','nama']);
    if ($prov) $query = $query->where('provinsi_id',$prov);
    return $query->orderBy('nama','asc')->get();
  }

  public function allV2($kec=null, Request $request)
  {
    $query = $this->repo->select(['id','provinsi_id','nama']);
    if ($kec) $query = $query->whereRaw("id like " . "'" . substr($kec, 0, 4) . "%'");
    // return
    return [
      'items' => $query->orderBy('nama','asc')->get(),
    ];
  }

  public function searchAll($prov=null, Request $request)
  {
    $query = $request->get('q');
    $cari = $this->repo
      ->select(['id','provinsi_id','nama'])
      ->orWhereRaw(
        "UPPER(nama) like " . "'%" . strtoupper($query) . "%'"
      );
    if ($prov) $cari = $cari->where('provinsi_id',$prov);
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
  public function search($prov=null,Request $request)
  {
    $query = $this->repo->query();
    if ($prov) $query = $query->where('provinsi_id',$prov);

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
      'provinsi_id',
      'nama',
    ]);
  }

  /**
   * @param Kabupaten $repo
   *
   * @return Kabupaten
   */
  public function show(Kabupaten $repo)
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
      'provinsi_id' => $request->provinsi_id,
      'nama' => $request->nama
    ]);

    $saved = $this->repo->save($repo, $request->input());

    return $saved ? $this->redirectResponse($request, 'Data BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Data GAGAL disimpan!', 'error');
  }

  /**
   * @param Kabupaten              $repo
   * @param UpdateKabupatenRequest $request
   *
   * @return mixed
   */
  public function update(Kabupaten $repo, Request $request)
  {
    $this->authorize('Manage Referensi');
    $repo->fill([
      'id' => $request->id,
      'provinsi_id' => $request->provinsi_id,
      'nama' => $request->nama,
    ]);

    $saved = $this->repo->save($repo, $request->input());

    return $saved ? $this->redirectResponse($request, 'Data BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Data GAGAL diupdate!', 'error');
  }

  /**
   * @param Kabupaten    $repo
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Kabupaten $repo, Request $request)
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
