<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\PelatihanDokumen;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PelatihanDokumenRepository;

class PelatihanDokumenController extends BackendController
{
  /**
   * @var PelatihanDokumenRepository
   */
  protected $pelatihan_dokumen;

  /**
   * Create a new controller instance.
   *
   * @param PelatihanDokumenRepository $pelatihan_dokumen
   */
  public function __construct(PelatihanDokumenRepository $pelatihan_dokumen)
  {
    $this->pelatihan_dokumen = $pelatihan_dokumen;
  }

  public function all(Request $request)
  {
    return $this->pelatihan_dokumen->select(['id', 'nama'])->actives()->orderBy('created_at')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->pelatihan_dokumen
      ->select(['id', 'nama'])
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
    $query = $this->pelatihan_dokumen->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
      'keterangan'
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
        'pelatihan_dokumen'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'nama',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param PelatihanDokumen $pelatihan_dokumen
   *
   * @return PelatihanDokumen
   */
  public function show(PelatihanDokumen $pelatihan_dokumen)
  {
    return $pelatihan_dokumen;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $pelatihan_dokumen = $this->pelatihan_dokumen->make([
      'nama' => $request->nama,
      'keterangan' => $request->keterangan
    ]);

    $saved = $this->pelatihan_dokumen->save($pelatihan_dokumen, $request->input());

    return $saved ? $this->redirectResponse($request, 'Pelatihan Dokumen BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Pelatihan Dokumen GAGAL disimpan!', 'error');
  }

  /**
   * @param PelatihanDokumen              $pelatihan_dokumen
   * @param UpdatePelatihanDokumenRequest $request
   *
   * @return mixed
   */
  public function update(PelatihanDokumen $pelatihan_dokumen, Request $request)
  {
    $this->authorize('Manage Referensi');
    $pelatihan_dokumen->fill([
      'nama' => $request->nama,
      'keterangan' => $request->keterangan,
    ]);

    $saved = $this->pelatihan_dokumen->save($pelatihan_dokumen, $request->input());

    return $saved ? $this->redirectResponse($request, 'Pelatihan Dokumen BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Pelatihan Dokumen GAGAL diupdate!', 'error');
  }

  /**
   * @param PelatihanDokumen    $pelatihan_dokumen
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(PelatihanDokumen $pelatihan_dokumen, Request $request)
  {
    $this->authorize('Manage Content');

    try {
      $this->pelatihan_dokumen->destroy($pelatihan_dokumen);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Pelatihan Dokumen tersebut tidak bisa dihapus! Jika Pelatihan Dokumen tersebut telah digunakan untuk pemberkasan maka tidak bisa dihapus.','error');
    }


    return $this->redirectResponse($request, 'Pelatihan Dokumen telah dihapus!');
  }

  public function activeToggle(PelatihanDokumen $pelatihan_dokumen)
  {
    $this->authorize('Manage Content');
    $pelatihan_dokumen->update(['active' => !$pelatihan_dokumen->active]);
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

        $this->pelatihan_dokumen->batchDestroy($ids);

        return $this->redirectResponse($request, 'Pelatihan Dokumen terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Content');

        $this->pelatihan_dokumen->batchActivate($ids);

        return $this->redirectResponse($request, 'Pelatihan Dokumen terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Content');

        $this->pelatihan_dokumen->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Pelatihan Dokumen terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
