<?php

namespace App\Http\Controllers\Backend\Pendamping;

use Illuminate\Http\Request;
use App\Models\ProfilPendamping;
use App\Models\PendampingDokumen;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PendampingDokumenRepository;

class PendampingDokumenController extends BackendController
{
  /**
   * @var PendampingDokumenRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param PendampingDokumenRepository $repo
   */
  public function __construct(PendampingDokumenRepository $repo)
  {
    $this->repo = $repo;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->repo->select(['id', 'nama', 'keterangan'])->actives();
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
  }

  public function searchAll($record, Request $request)
  {
    $record = ProfilPendamping::findBySlug($record);
    $query = $request->get('q');
    $cari = $this->repo
      ->select(['id', 'nama', 'created_at'])
      ->actives()
      ->where('pendamping_id', $record->id)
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
  public function search($record, Request $request)
  {
    $record = ProfilPendamping::findBySlug($record);

    $query = $this->repo->query()->where('pendamping_id', $record->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
      'keterangan',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama',
          'keterangan',
        ],
        [
          'Nama Dokumen',
          'Keterangan',
        ],
        'repo'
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
   * @param PendampingDokumen $repo
   *
   * @return PendampingDokumen
   */
  public function show(PendampingDokumen $repo)
  {
    return $repo;
  }

  /**
   * @param StorePendampingDokumenRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Upload Dokumen Sendiri');

    $record_id = auth()->user()->profil->id;
    $jenis_dokumen_id = $request->jenis_dokumen['id'];
    $nama_dokumen = empty($request->nama) ? $request->jenis_dokumen['nama'] : $request->nama;
    $request->merge(['pendamping_id' => $record_id, 'jenis_dokumen_id' => $jenis_dokumen_id, 'nama' => $nama_dokumen]);
    $repo = $this->repo->make(
      $request->only(
        'pendamping_id',
        'jenis_dokumen_id',
        'nama',
        'keterangan'
      )
    );

    $this->repo->save($repo, $request->input(), $request->file('file'));

    return $this->redirectResponse($request, 'Dokumen berhasil disimpan.');
  }

  /**
   * @param PendampingDokumen              $repo
   * @param UpdatePendampingDokumenRequest $request
   *
   * @return mixed
   */
  public function update($repo, Request $request)
  {
    $this->authorize('Upload Dokumen Sendiri');

    $repo = PendampingDokumen::findBySlug($repo);

    $jenis_dokumen_id = $request->jenis_dokumen['id'];
    $nama_dokumen = empty($request->nama) ? $request->jenis_dokumen['nama'] : $request->nama;
    $request->merge(['jenis_dokumen_id' => $jenis_dokumen_id, 'nama' => $nama_dokumen]);
    $repo->fill(
      $request->only('jenis_dokumen_id', 'nama', 'keterangan')
    );

    $this->repo->save($repo, $request->input(), $request->file('file'));

    return $this->redirectResponse($request, 'Dokumen berhasil diupdate.');
  }

  /**
   * @param PendampingDokumen    $repo
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($repo, Request $request)
  {
    $this->authorize('Upload Dokumen Sendiri');

    $repo = PendampingDokumen::findBySlug($repo);

    $this->repo->destroy($repo);

    return $this->redirectResponse($request, 'Dokumen telah dihapus!');
  }

  public function activeToggle($repo)
  {
    $this->authorize('Upload Dokumen Sendiri');

    $repo = PendampingDokumen::findBySlug($repo);

    $repo->update(['active' => !$repo->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Upload Dokumen Sendiri');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->repo->batchDestroy($ids);

        return $this->redirectResponse($request, 'Dokumen terpilih telah dihapus!');
        break;
      case 'activate':
        $this->repo->batchActivate($ids);

        return $this->redirectResponse($request, 'Dokumen terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->repo->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Dokumen terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
