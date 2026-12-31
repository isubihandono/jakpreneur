<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\AktifitasTahapan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\AktifitasTahapanRepository;
use App\Http\Controllers\Backend\BackendController;

class AktifitasTahapanController extends BackendController
{
  /**
   * @var AktifitasTahapanRepository
   */
  protected $aktifitas_tahapans;

  /**
   * Create a new controller instance.
   *
   * @param AktifitasTahapanRepository $aktifitas_tahapans
   */
  public function __construct(AktifitasTahapanRepository $aktifitas_tahapans)
  {
    $this->aktifitas_tahapans = $aktifitas_tahapans;
  }

  public function all()
  {
    return $this->aktifitas_tahapans->select(['id','urutan','nama'])->actives()->orderBy('urutan', 'asc')->get();
  }

  public function nextUrutan()
  {
    return $this->aktifitas_tahapans->nextUrutan();
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->aktifitas_tahapans->select(['id', 'urutan', 'nama', 'keterangan','active'])->actives();
    return $query->orderBy('urutan', 'asc')->limit($limit)->get();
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
    $query = $this->aktifitas_tahapans->query()->orderBy('urutan','ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'urutan',
          'nama',
        ],
        [
          'Urutan',
          'Nama',
        ],
        'tahapan'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'tahapan_id',
      'urutan',
      'nama',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param AktifitasTahapan $aktifitas_tahapan
   *
   * @return AktifitasTahapan
   */
  public function show(AktifitasTahapan $aktifitas_tahapan)
  {
    return $aktifitas_tahapan;
  }

  /**
   * @param StoreAktifitasTahapanRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $aktifitas_tahapan = $this->aktifitas_tahapans->make(
      $request->only(
        'tahapan_id',
        'urutan',
        'nama',
        'keterangan'
      )
    );

    $this->aktifitas_tahapans->save($aktifitas_tahapan, $request->input());

    return $this->redirectResponse($request, 'AktifitasTahapan berhasil disimpan.');
  }

  /**
   * @param AktifitasTahapan              $aktifitas_tahapan
   * @param UpdateAktifitasTahapanRequest $request
   *
   * @return mixed
   */
  public function update(AktifitasTahapan $aktifitas_tahapan, Request $request)
  {
    $this->authorize('Manage Referensi');

    $aktifitas_tahapan->fill(
      $request->only('urutan', 'nama')
    );

    $this->aktifitas_tahapans->save($aktifitas_tahapan, $request->input());

    return $this->redirectResponse($request, 'AktifitasTahapan berhasil diupdate.');
  }

  /**
   * @param AktifitasTahapan    $aktifitas_tahapan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(AktifitasTahapan $aktifitas_tahapan, Request $request)
  {
    $this->authorize('Manage Referensi');

    $this->aktifitas_tahapans->destroy($aktifitas_tahapan);

    return $this->redirectResponse($request, 'AktifitasTahapan telah dihapus!');
  }

  public function activeToggle(AktifitasTahapan $aktifitas_tahapan)
  {
    $this->authorize('Manage Referensi');
    $aktifitas_tahapan->update(['active' => !$aktifitas_tahapan->active]);
  }

  public function up(AktifitasTahapan $aktifitas_tahapan, AktifitasTahapan $prev)
  {
    $this->authorize('Manage Referensi');
    $urutan = $aktifitas_tahapan->urutan;
    $aktifitas_tahapan->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down(AktifitasTahapan $aktifitas_tahapan, AktifitasTahapan $next)
  {
    $this->authorize('Manage Referensi');
    $urutan = $aktifitas_tahapan->urutan;
    $aktifitas_tahapan->update(['urutan' => $next->urutan]);
    $next->update(['urutan' => $urutan]);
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
        $this->authorize('Manage Referensi');

        $this->aktifitas_tahapans->batchDestroy($ids);

        return $this->redirectResponse($request, 'AktifitasTahapan terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Referensi');

        $this->aktifitas_tahapans->batchActivate($ids);

        return $this->redirectResponse($request, 'AktifitasTahapan terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Referensi');

        $this->aktifitas_tahapans->batchDeactivate($ids);

        return $this->redirectResponse($request, 'AktifitasTahapan terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
