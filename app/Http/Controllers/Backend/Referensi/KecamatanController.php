<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Kecamatan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\KecamatanRepository;

class KecamatanController extends BackendController
{
  /**
   * @var KecamatanRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param KecamatanRepository $repo
   */
  public function __construct(KecamatanRepository $repo)
  {
    $this->repo = $repo;
  }

  public function all($kab=null,Request $request)
  {
    $query = $this->repo->select(['id','kabupaten_id','nama']);
    if ($kab) $query = $query->where('kabupaten_id',$kab);
    return $query->orderBy('nama','asc')->get();
  }

  public function allV2($kab=null,Request $request)
  {
    $query = $this->repo->select(['id','kabupaten_id','nama']);
    if ($kab) $query = $query->whereRaw("kabupaten_id like " . "'" . $kab . "%'");
    // return
    return [
      'items' => $query->orderBy('nama','asc')->get(),
    ];
  }

  public function searchAll($kab=null,Request $request)
  {
    $query = $request->get('q');
    $cari = $this->repo
      ->select(['id','kabupaten_id','nama'])
      ->orWhereRaw(
        "UPPER(nama) like " . "'%" . strtoupper($query) . "%'"
      );
      if ($kab) $cari = $cari->where('kabupaten_id',$kab);
    return [
      'items' => $cari->get(),
    ];
  }

  public function searchFilter($kab=null,Request $request)
  {
    // dd($kab);
    $query = $request->get('q');
    $cari = $this->repo
      ->select(['id','kabupaten_id','nama'])
      ->orWhereRaw(
        "UPPER(nama) like " . "'%" . strtoupper($query) . "%'"
      );
      if($kab==0){
        $cari->where('kabupaten_id','like',"31%");
      }else{
        $cari->where('kabupaten_id',$kab);
      }
      // if ($kab) $cari = $cari->where('kabupaten_id',$kab);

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
  public function search($kab=null,Request $request)
  {
    $query = $this->repo->query();
    if ($kab) $query = $query->where('kabupaten_id',$kab);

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
      'kabupaten_id',
      'nama',
    ]);
  }

  /**
   * @param Kecamatan $repo
   *
   * @return Kecamatan
   */
  public function show(Kecamatan $repo)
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
      'kabupaten_id' => $request->kabupaten_id,
      'nama' => $request->nama
    ]);

    $saved = $this->repo->save($repo, $request->input());

    return $saved ? $this->redirectResponse($request, 'Data BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Data GAGAL disimpan!', 'error');
  }

  /**
   * @param Kecamatan              $repo
   * @param UpdateKecamatanRequest $request
   *
   * @return mixed
   */
  public function update(Kecamatan $repo, Request $request)
  {
    $this->authorize('Manage Referensi');
    $repo->fill([
      'id' => $request->id,
      'kabupaten_id' => $request->kabupaten_id,
      'nama' => $request->nama,
    ]);

    $saved = $this->repo->save($repo, $request->input());

    return $saved ? $this->redirectResponse($request, 'Data BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Data GAGAL diupdate!', 'error');
  }

  /**
   * @param Kecamatan    $repo
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Kecamatan $repo, Request $request)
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
