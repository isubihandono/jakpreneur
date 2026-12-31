<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Http\Controllers\Backend\BackendController;
use App\Models\PesertaAktifHistory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GeneralReferensi;
use App\Models\ProfilPeserta;
use App\Models\User;
use App\Repositories\Contracts\KategoriNonAktifRepository;
use App\Utils\RequestSearchQuery;

class PesertaAktifHistoryController extends BackendController
{

  /**
   * @var KategoriNonAktifRepository
   */
  protected $repos;

  public function __construct(KategoriNonAktifRepository $repos)
  {
    $this->repos = $repos;
  }

  public function stores(Request $request)
  {
    $slug = $request->slug;
    $kategori_id = $request->kategori_id;


    \DB::transaction(function () use ($slug, $kategori_id) {
      $check = ProfilPeserta::findBySlug($slug);
      $update = $check->update(['active' => false]);

      if ($update) {
        // dd($check->id);
        $user = $check->id;
        // $updateUser = $user->update(['active' => false]);
        $updateUser = User::where('profil_id', $user)->update(['active' => false]);
      }

      if ($updateUser) {
        $inset = PesertaAktifHistory::create([
          'peserta_id' => $check->id,
          'kategori_id' => $kategori_id,
          'status_aktif' => $check->active,
          'status_desc' => null,
        ]);
      }
    });

    $message = 'Peserta Berhasil Dinon-aktifkan';
    return $this->redirectResponse($request, $message, $type = 'success');
  }

  public function index(Request $request)
  {
    $query = $this->repos->query()->where('jenis_referensi', 6);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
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

    $repos = $this->repos->make(
      $request->only(
        'jenis_referensi',
        'nama',
        'description',
        'active'
      )
    );

    $this->repos->save($repos, $request->input());

    return $this->redirectResponse($request, 'Kategori berhasil disimpan.');
  }

  public function show($id)
  {
    $id = GeneralReferensi::findBySlugOrFail($id);
    return $id;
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
        'active'
      )
    );

    $this->repos->save($kategori, $request->input());

    return $this->redirectResponse($request, 'Kategori berhasil diupdate.');
  }

  public function destroy($id, Request $request)
  {
    $this->authorize('Manage Referensi');
    $kategori = GeneralReferensi::findBySlugOrFail($id);

    $this->repos->destroy($kategori);

    return $this->redirectResponse($request, 'Kategori telah dihapus!');
  }

  public function activeToggle($id)
  {
    $this->authorize('Manage Referensi');
    $kategori = GeneralReferensi::findBySlugOrFail($id);

    $kategori->update(['active' => !$kategori->active]);
  }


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

        return $this->redirectResponse($request, 'Kategori terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Referensi');

        $this->repos->batchActivate($id);

        return $this->redirectResponse($request, 'Kategori terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Referensi');

        $this->repos->batchDeactivate($id);

        return $this->redirectResponse($request, 'Kategori terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

}
