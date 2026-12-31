<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\InvestorPemodal;
use App\Repositories\Contracts\InvestorPemodalanRepository;
use App\Utils\RequestSearchQueryOracle;
use Illuminate\Http\Request;

class InvestorPemodalanController extends BackendController
{
     /**
   * @var InvestorPemodalanRepository
   */
  protected $repos;

  public function __construct(InvestorPemodalanRepository $repos)
  {
    $this->repos = $repos;
  }
  public function search(Request $request)
  {
    $this->authorize('Manage Referensi');
    $query = $this->repos->query();

    $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
      'nama',
      'kategori',
    ]);


    return $requestSearchQuery->result([
      'id',
      'nama',
      'kategori',
    ]);
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');
    $data = $this->repos->make(
      $request->only(
        'nama',
        'kategori'
      )
    );

    $this->repos->save($data, $request->input());
    return $this->redirectResponse($request, 'Investor Pemodal berhasil disimpan.');
  }

  public function update($id, Request $request)
  {
    $this->authorize('Manage Referensi');
    $kategori = InvestorPemodal::findBySlugOrFail($id);

    $kategori->fill(
      $request->only(
        'nama',
        'kategori'
      )
    );

    $this->repos->save($kategori, $request->input());

    return $this->redirectResponse($request, 'Investor Pemodal berhasil diupdate.');
  }


  public function show($kategori_pemasaran)
  {
    $this->authorize('Manage Referensi');
    $kategori_pemasaran = InvestorPemodal::findBySlugOrFail($kategori_pemasaran);
    return $kategori_pemasaran;
  }

  public function activeToggle($kategori_pemasaran)
  {
    $this->authorize('Manage Referensi');
    $kategori_pemasaran = InvestorPemodal::findBySlugOrFail($kategori_pemasaran);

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

        return $this->redirectResponse($request, 'Investor Pemodal terpilih telah dihapus!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function destroy($kategori_pemasaran, Request $request)
  {
    $this->authorize('Manage Referensi');
    $kategori_pemasaran = InvestorPemodal::findBySlugOrFail($kategori_pemasaran);

    $this->repos->destroy($kategori_pemasaran);

    return $this->redirectResponse($request, 'Investor Pemodal telah dihapus!');
  }
}
