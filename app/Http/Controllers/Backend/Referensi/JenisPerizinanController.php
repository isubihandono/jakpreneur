<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\JenisPerizinan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\JenisPerizinanRepository;
use App\Http\Controllers\Backend\BackendController;

class JenisPerizinanController extends BackendController
{
  /**
   * @var JenisPerizinanRepository
   */
  protected $jenis_izins;

  /**
   * Create a new controller instance.
   *
   * @param JenisPerizinanRepository $jenis_izins
   */
  public function __construct(JenisPerizinanRepository $jenis_izins)
  {
    $this->jenis_izins = $jenis_izins;
  }

  public function all()
  {
    return $this->jenis_izins->select(['id','kode','nama', 'keterangan'])->actives()->orderBy('created_at', 'asc')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->jenis_izins
                      ->query()
                      ->actives()
                      ->where("nama", 'like', "%$query%")
                      ->orWhere("kode", 'like', "%$query%");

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
    $query = $this->jenis_izins->query()->orderBy('created_at', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'kode',
          'nama',
          'keterangan',
        ],
        [
          'Kode',
          'Jenis Perizinan',
          'Keterangan',
        ],
        'jenis_izin'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'kode',
      'nama',
      'keterangan',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param JenisPerizinan $jenis_izin
   *
   * @return JenisPerizinan
   */
  public function show(JenisPerizinan $jenis_izin)
  {
    return $jenis_izin;
  }

  /**
   * @param StoreJenisPerizinanRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $jenis_izin = $this->jenis_izins->make(
      $request->only(
        'kode',
        'nama',
        'keterangan',
        'active'
      )
    );

    $this->jenis_izins->save($jenis_izin, $request->input());

    return $this->redirectResponse($request, 'Jenis Perizinan berhasil disimpan.');
  }

  /**
   * @param JenisPerizinan              $jenis_izin
   * @param UpdateJenisPerizinanRequest $request
   *
   * @return mixed
   */
  public function update(JenisPerizinan $jenis_izin, Request $request)
  {
    $this->authorize('Manage Referensi');

    $jenis_izin->fill(
      $request->only(
        'kode',
        'nama',
        'keterangan',
        'active'
      )
    );

    $this->jenis_izins->save($jenis_izin, $request->input());

    return $this->redirectResponse($request, 'Jenis Perizinan berhasil diupdate.');
  }

  /**
   * @param JenisPerizinan    $jenis_izin
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(JenisPerizinan $jenis_izin, Request $request)
  {
    $this->authorize('Manage Referensi');

    $this->jenis_izins->destroy($jenis_izin);

    return $this->redirectResponse($request, 'Jenis Perizinan telah dihapus!');
  }

  public function activeToggle(JenisPerizinan $jenis_izin)
  {
    $this->authorize('Manage Referensi');
    $jenis_izin->update(['active' => !$jenis_izin->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Referensi');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->jenis_izins->batchDestroy($ids);

        return $this->redirectResponse($request, 'Jenis Perizinan terpilih telah dihapus!');
        break;
      case 'activate':
        $this->jenis_izins->batchActivate($ids);

        return $this->redirectResponse($request, 'Jenis Perizinan terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->jenis_izins->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Jenis Perizinan terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
