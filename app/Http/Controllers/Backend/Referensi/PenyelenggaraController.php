<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Http\Controllers\Backend\BackendController;
use App\Models\GeneralReferensi;
use App\Models\Penyelenggara;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Repositories\Contracts\PenyelenggaraRepository;

class PenyelenggaraController extends BackendController
{
  /**
   * @var PenyelenggaraRepository
   */
  protected $repos;

  /**
   * Create a new controller instance.
   *
   * @param PenyelenggaraRepository $repos
   */

  public function __construct(PenyelenggaraRepository $repos)
  {
    $this->repos = $repos;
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
    $query = $this->repos->select([
      'ref_penyelenggara.id',
      'ref_penyelenggara.nama_penyelenggara',
      'ref_penyelenggara.tipe',
      'ref_penyelenggara.deskripsi',
      'ref_general.nama'
    ])
    ->join('ref_general', 'ref_general.id', '=', 'ref_penyelenggara.tipe');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_penyelenggara.nama_Penyelenggara',
      'ref_penyelenggara.deskripsi',
      'ref_general.nama'
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama_Penyelenggara',
          'tipe',
          'deskripsi',
        ],
        [
          'Nama Penyelenggara',
          'Tipe',
          'Deskripsi',
        ],
        'penyelenggara'
      );
    }

    return $requestSearchQuery->result();
  }

  /**
   * @param Penyelenggara
   *
   * @return Penyelenggara
   */
  public function show($penyelenggara)
  {
    $penyelenggara = Penyelenggara::findBySlugOrFail($penyelenggara);
    return $penyelenggara;
  }

  public function searchTipe(Request $request)
  {
    $cari = GeneralReferensi::whereNotNull('id')->where('jenis_referensi', 4)->actives();
    if ($request->search) {
      $cari = $cari->where('id', $request->search);
    }

    return [
      'items' => $cari->get(),
    ];
  }


  /**
   * @param StorePenyelenggara Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');
    $penyelenggara = $this->repos->make(
      $request->only(
        'nama_penyelenggara',
        'deskripsi',
        'tipe'
      )
    );

    $this->repos->save($penyelenggara, $request->input());
    return $this->redirectResponse($request, 'Penyelenggara berhasil disimpan.');
  }

  /**
   * @param Penyelenggara
   * @param UpdatePenyelenggaraRequest
   *
   * @return mixed
   */
  public function update($penyelenggara, Request $request)
  {
    $this->authorize('Manage Referensi');
    $penyelenggara = Penyelenggara::findBySlugOrFail($penyelenggara);

    $penyelenggara->fill(
      $request->only(
        'nama_penyelenggara',
        'tipe',
        'deskripsi'
      )
    );

    $this->repos->save($penyelenggara, $request->input());

    return $this->redirectResponse($request, 'Penyelenggara berhasil diupdate.');
  }

  /**
   * @param Penyelenggara
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($penyelenggara, Request $request)
  {
    $this->authorize('Manage Referensi');
    $penyelenggara = Penyelenggara::findBySlugOrFail($penyelenggara);

    $this->repos->destroy($penyelenggara);

    return $this->redirectResponse($request, 'Penyelenggara telah dihapus!');
  }

  // public function activeToggle($penyelenggara)
  // {
  //   $this->authorize('Manage Referensi');
  //   $penyelenggara = Penyelenggara::findBySlugOrFail($penyelenggara);

  //   $penyelenggara->update(['active' => !$penyelenggara->active]);
  // }


  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $id = $request->get('id');

    switch ($action) {
      case 'destroy':
        $this->authorize('Manage Referensi');

        $this->repos->batchDestroy($id);

        return $this->redirectResponse($request, 'Penyelenggara terpilih telah dihapus!');
        break;
      // case 'activate':
      //   $this->authorize('Manage Referensi');

      //   $this->repos->batchActivate($id);

      //   return $this->redirectResponse($request, 'Penyelenggara terpilih telah diaktifkan.');
      //   break;
      // case 'deactivate':
      //   $this->authorize('Manage Referensi');

      //   $this->repos->batchDeactivate($id);

      //   return $this->redirectResponse($request, 'Penyelenggara terpilih telah dinonaktifkan.');
      //   break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
