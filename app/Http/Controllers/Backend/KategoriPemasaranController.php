<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Backend\BackendController;
use App\Models\GeneralReferensi;
use App\Repositories\Contracts\KategoriPemasaranKatalogRepository;
use App\Utils\RequestSearchQueryOracle;

class KategoriPemasaranController extends BackendController
{
  /**
   * @var KategoriPemasaranKatalogRepository
   */
  protected $repos;

  public function __construct(KategoriPemasaranKatalogRepository $repos)
  {
    $this->repos = $repos;
  }

  public function search(Request $request)
  {
    $this->authorize('Manage Referensi');
    $query = $this->repos->query()->where('jenis_referensi', 11);

    $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
      'nama',
      'description',
    ]);

    // if ($request->get('exportData')) {
    // }

    return $requestSearchQuery->result([
      'id',
      'nama',
      'description',
      'active',
    ]);
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');
    $data = $this->repos->make(
      $request->only(
        'jenis_referensi',
        'nama',
        'description',
        'active',
        'code'
      )
    );

    $this->repos->save($data, $request->input());
    return $this->redirectResponse($request, 'Kategori Pemasaran berhasil disimpan.');
  }

  public function update($id, Request $request)
  {
    $this->authorize('Manage Referensi');
    $kategori = GeneralReferensi::findBySlugOrFail($id);

    $kategori->fill(
      $request->only(
        'jenis_referensi',
        'nama',
        'description',
        'active',
        'code'
      )
    );

    $this->repos->save($kategori, $request->input());

    return $this->redirectResponse($request, 'Kategori Pemasaran berhasil diupdate.');
  }


  public function show($kategori_pemasaran)
  {
    $this->authorize('Manage Referensi');
    $kategori_pemasaran = GeneralReferensi::findBySlugOrFail($kategori_pemasaran);
    return $kategori_pemasaran;
  }

  public function activeToggle($kategori_pemasaran)
  {
    $this->authorize('Manage Referensi');
    $kategori_pemasaran = GeneralReferensi::findBySlugOrFail($kategori_pemasaran);

    $kategori_pemasaran->update(['active' => !$kategori_pemasaran->active]);
  }

  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $id = $request->get('id');

    switch ($action) {
      case 'destroy':
        $this->authorize('Manage Referensi');

        $this->repos->batchDestroy($id);

        return $this->redirectResponse($request, 'Kategori Pemasaran terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Referensi');

        $this->repos->batchActivate($id);

        return $this->redirectResponse($request, 'Kategori Pemasaran terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Referensi');

        $this->repos->batchDeactivate($id);

        return $this->redirectResponse($request, 'Kategori Pemasaran terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function destroy($kategori_pemasaran, Request $request)
  {
    $this->authorize('Manage Referensi');
    $kategori_pemasaran = GeneralReferensi::findBySlugOrFail($kategori_pemasaran);

    $this->repos->destroy($kategori_pemasaran);

    return $this->redirectResponse($request, 'Kategori Pemasaran telah dihapus!');
  }
}
