<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Kelurahan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\KelurahanRepository;

class KelurahanController extends BackendController
{
  /**
   * @var KelurahanRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param KelurahanRepository $repo
   */
  public function __construct(KelurahanRepository $repo)
  {
    $this->repo = $repo;
  }

  public function all($kec = null, Request $request)
  {
    $query = $this->repo->select(['id', 'kecamatan_id', 'nama']);
    if ($kec) $query = $query->where('kecamatan_id', $kec);

    return $query->orderBy('nama', 'asc')->get();
  }

  public function searchAll($kec = null, Request $request)
  {
    $query = $request->get('q');
    $cari = $this->repo
      ->select(['id', 'kecamatan_id', 'nama'])
      ->orWhereRaw(
        "UPPER(nama) like " . "'%" . strtoupper($query) . "%'"
      );
    if ($kec) $cari = $cari->where('kecamatan_id', $kec);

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
  public function search($kec = null, Request $request)
  {
    $query = $this->repo->query();
    if ($kec) $query = $query->where('kecamatan_id', $kec);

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
      'kecamatan_id',
      'nama',
    ]);
  }

  /**
   * @param Kelurahan $repo
   *
   * @return Kelurahan
   */
  public function show(Kelurahan $repo)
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
      'kecamatan_id' => $request->kecamatan_id,
      'nama' => $request->nama
    ]);

    $saved = $this->repo->save($repo, $request->input());

    return $saved ? $this->redirectResponse($request, 'Data BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Data GAGAL disimpan!', 'error');
  }

  /**
   * @param Kelurahan              $repo
   * @param UpdateKelurahanRequest $request
   *
   * @return mixed
   */
  public function update(Kelurahan $repo, Request $request)
  {
    $this->authorize('Manage Referensi');
    $repo->fill([
      'id' => $request->id,
      'kecamatan_id' => $request->kecamatan_id,
      'nama' => $request->nama,
    ]);

    $saved = $this->repo->save($repo, $request->input());

    return $saved ? $this->redirectResponse($request, 'Data BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Data GAGAL diupdate!', 'error');
  }

  /**
   * @param Kelurahan    $repo
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Kelurahan $repo, Request $request)
  {
    $this->authorize('Manage Content');

    try {
      $this->repo->destroy($repo);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Data tersebut tidak bisa dihapus! Jika Data tersebut telah digunakan untuk pemberkasan maka tidak bisa dihapus.', 'error');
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

  public function searchByName(Request $request){
    $namaKelurahan = $request->name;
    $result = Kelurahan::where('nama_kemendagri', '=', $namaKelurahan)
    ->with(['kecamatan','kecamatan.kabupaten','kecamatan.kabupaten.provinsi'])
    ->whereHas('kecamatan', function($query) use ($request){
      $query->where('nama_kemendagri', '=', $request->kec);
    });
    $result = $result->first();
    $map = [];
    if(!empty($result)){
      $map = [
        'kelurahan_id' => $result->id,
        'nama_kelurahan' => $result->nama,
        'kecamatan_id' => $result->kecamatan->id,
        'nama_kecamatan' => $result->kecamatan->nama,
        'kabupaten_id' => $result->kecamatan->kabupaten->id,
        'nama_kabupaten' => $result->kecamatan->kabupaten->nama,
        'provinsi_id' => $result->kecamatan->kabupaten->provinsi->id,
        'nama_provinsi' => $result->kecamatan->kabupaten->provinsi->nama,
      ];
    }
    return response()->json($map);
  }
}
