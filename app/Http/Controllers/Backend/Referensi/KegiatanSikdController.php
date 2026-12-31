<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\KegiatanSikd;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\KegiatanSikdRepository;

class KegiatanSikdController extends BackendController
{
  /**
   * @var KegiatanSikdRepository
   */
  protected $kegiatan_sikd;

  /**
   * Create a new controller instance.
   *
   * @param KegiatanSikdRepository $kegiatan_sikd
   */
  public function __construct(KegiatanSikdRepository $kegiatan_sikd)
  {
    $this->kegiatan_sikd = $kegiatan_sikd;
  }

  public function all(Request $request)
  {
    return $this->kegiatan_sikd->select(['id', 'nama_kegiatan'])->orderBy('created_at')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->kegiatan_sikd
      ->select(['id', 'nama_kegiatan'])
      ->actives()
      ->where("nama_kegiatan", 'like', "%$query%");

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
    $query = $this->kegiatan_sikd->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama_kegiatan',
      'keterangan'
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama_kegiatan',
          'keterangan',
        ],
        [
          'Nama Dokumen',
          'Keterangan',
        ],
        'kegiatan_sikd'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'nama_kegiatan',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param KegiatanSikd $pelatihan_dokuman
   *
   * @return KegiatanSikd
   */
  public function show(KegiatanSikd $pelatihan_dokuman)
  {
    return $pelatihan_dokuman;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $kegiatan_sikd = $this->kegiatan_sikd->make([
      'nama_kegiatan' => $request->nama_kegiatan,
      'keterangan' => $request->keterangan
    ]);

    $saved = $this->kegiatan_sikd->save($kegiatan_sikd, $request->input());

    return $saved ? $this->redirectResponse($request, 'Mapping Kegiatan SIKD BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Mapping Kegiatan SIKD GAGAL disimpan!', 'error');
  }

  /**
   * @param KegiatanSikd              $kegiatan_sikd
   * @param UpdateKegiatanSikdRequest $request
   *
   * @return mixed
   */
  public function update(KegiatanSikd $pelatihan_dokuman, Request $request)
  {
    $this->authorize('Manage Referensi');
    $pelatihan_dokuman->fill([
      'nama_kegiatan' => $request->nama_kegiatan,
      'keterangan' => $request->keterangan,
    ]);

    $saved = $this->kegiatan_sikd->save($pelatihan_dokuman, $request->input());

    return $saved ? $this->redirectResponse($request, 'Mapping Kegiatan SIKD BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Mapping Kegiatan SIKD GAGAL diupdate!', 'error');
  }

  /**
   * @param KegiatanSikd    $kegiatan_sikd
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(KegiatanSikd $pelatihan_dokuman, Request $request)
  {
    $this->authorize('Manage Content');

    $this->kegiatan_sikd->destroy($pelatihan_dokuman);

    return $this->redirectResponse($request, 'Mapping Kegiatan SIKD telah dihapus!');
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

        $this->kegiatan_sikd->batchDestroy($ids);

        return $this->redirectResponse($request, 'Mapping Kegiatan SIKD terpilih telah dihapus!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
