<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\JenisDokumen;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Repositories\Contracts\JenisDokumenRepository;
use App\Http\Controllers\Backend\BackendController;

class JenisDokumenController extends BackendController
{
  /**
   * @var JenisDokumenRepository
   */
  protected $jenis_doks;

  /**
   * Create a new controller instance.
   *
   * @param JenisDokumenRepository $jenis_doks
   */
  public function __construct(JenisDokumenRepository $jenis_doks)
  {
    $this->jenis_dokumens = $jenis_doks;
  }

  public function all()
  {
    return $this->jenis_dokumens->select([
      'id',
      'nama',
      'multiple',
      'extension',
      'max_size',
      'keterangan',
      'active',
    ])->actives()->orderBy('created_at', 'asc')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->jenis_dokumens
                      ->query()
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
    $query = $this->jenis_dokumens->query()->orderBy('created_at', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query, ['nama']);

    if ($request->get('exportData')) {
      $mapping = $query->get()->map(function ($row) {
        return [
          'Nama' => $row->nama,
          'Keterangan' => $row->keterangan,
          'Ukuran Maks' => $row->max_size,
          'Ekstensi' => $row->extension,
        ];
      });

      return $requestSearchQuery->fastExport($mapping, 'jenis_dokumen');
    }

    return $requestSearchQuery->result([
      'id',
      'nama',
      'multiple',
      'extension',
      'max_size',
      'keterangan',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param JenisDokumen $jenis_dok
   *
   * @return JenisDokumen
   */
  public function show(JenisDokumen $jenis_dok)
  {
    return $jenis_dok;
  }

  /**
   * @param StoreJenisDokumenRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $jenis_dok = $this->jenis_dokumens->make(
      $request->only(
        'nama',
        'multiple',
        'extension',
        'max_size',
        'keterangan',
        'active'
      )
    );

    $this->jenis_dokumens->save($jenis_dok, $request->input());

    return $this->redirectResponse($request, 'Jenis Dokumen berhasil disimpan.');
  }

  /**
   * @param JenisDokumen              $jenis_dok
   * @param UpdateJenisDokumenRequest $request
   *
   * @return mixed
   */
  public function update(JenisDokumen $jenis_dok, Request $request)
  {
    $this->authorize('Manage Referensi');

    $jenis_dok->fill(
      $request->only(
        'nama',
        'multiple',
        'extension',
        'max_size',
        'keterangan',
        'active'
      )
    );

    $this->jenis_dokumens->save($jenis_dok, $request->input());

    return $this->redirectResponse($request, 'Jenis Dokumen berhasil diupdate.');
  }

  /**
   * @param JenisDokumen    $jenis_dok
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(JenisDokumen $jenis_dok, Request $request)
  {
    $this->authorize('Manage Referensi');

    $this->jenis_dokumens->destroy($jenis_dok);

    return $this->redirectResponse($request, 'Jenis Dokumen telah dihapus!');
  }

  public function activeToggle(JenisDokumen $jenis_dok)
  {
    $this->authorize('Manage Referensi');
    $jenis_dok->update(['active' => !$jenis_dok->active]);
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
        $this->jenis_dokumens->batchDestroy($ids);

        return $this->redirectResponse($request, 'Jenis Dokumen terpilih telah dihapus!');
        break;
      case 'activate':
        $this->jenis_dokumens->batchActivate($ids);

        return $this->redirectResponse($request, 'Jenis Dokumen terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->jenis_dokumens->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Jenis Dokumen terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
