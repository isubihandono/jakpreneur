<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\PenilaianPertanyaan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\PenilaianPertanyaanRepository;
use App\Http\Controllers\Backend\BackendController;

class PenilaianPertanyaanController extends BackendController
{
  /**
   * @var PenilaianPertanyaanRepository
   */
  protected $pertanyaan;

  /**
   * Create a new controller instance.
   *
   * @param PenilaianPertanyaanRepository $pertanyaan
   */
  public function __construct(PenilaianPertanyaanRepository $pertanyaan)
  {
    $this->pertanyaan = $pertanyaan;
  }

  public function all()
  {
    return $this->pertanyaan->select(['id','pertanyaan'])->actives()->orderBy('urutan', 'asc')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->pertanyaan
                      ->query()
                      ->actives()
                      ->where("pertanyaan", 'like', "%$query%");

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
    $query = $this->pertanyaan->query()->orderBy('urutan', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'id',
          'pertanyaan',
          'active',
        ],
        [
          'ID',
          'Pertanyaan',
          'Aktif',
        ],
        'pertanyaan'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'pertanyaan',
      'urutan',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param PenilaianPertanyaan $pertanyaan
   *
   * @return PenilaianPertanyaan
   */
  public function show($pertanyaan)
  {
    $pertanyaan = PenilaianPertanyaan::findBySlug($pertanyaan);
    return $pertanyaan;
  }

  /**
   * @param StorePenilaianPertanyaanRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $pertanyaan = $this->pertanyaan->make(
      $request->only(
        'pertanyaan',
        'keterangan',
        'urutan',
        'active'
      )
    );

    $this->pertanyaan->save($pertanyaan, $request->input());

    return $this->redirectResponse($request, 'Pertanyaan Penilaian berhasil disimpan.');
  }

  /**
   * @param PenilaianPertanyaan              $pertanyaan
   * @param UpdatePenilaianPertanyaanRequest $request
   *
   * @return mixed
   */
  public function update(PenilaianPertanyaan $pertanyaan, Request $request)
  {
    $this->authorize('Manage Referensi');

    $pertanyaan = PenilaianPertanyaan::findBySlug($pertanyaan);
    $pertanyaan->fill(
      $request->only(
        'pertanyaan',
        'keterangan',
        'urutan',
        'active'
      )
    );

    $this->pertanyaan->save($pertanyaan, $request->input());

    return $this->redirectResponse($request, 'Pertanyaan Penilaian berhasil diupdate.');
  }

  public function up($pertanyaan, Request $request)
  {
    $this->authorize('Manage Referensi');
    $pertanyaan = PenilaianPertanyaan::findBySlug($pertanyaan);
    $pertanyaan->moveOrderUp();
    return $this->redirectResponse($request, 'Urutan naik');
  }

  public function down($pertanyaan, Request $request)
  {
    $this->authorize('Manage Referensi');
    $pertanyaan = PenilaianPertanyaan::findBySlug($pertanyaan);
    $pertanyaan->moveOrderDown();
    return $this->redirectResponse($request, 'Urutan turun');
  }

  public function start($pertanyaan, Request $request)
  {
    $this->authorize('Manage Referensi');
    $pertanyaan = PenilaianPertanyaan::findBySlug($pertanyaan);
    $pertanyaan->moveToStart();
    return $this->redirectResponse($request, 'Urutan naik');
  }

  public function end($pertanyaan, Request $request)
  {
    $this->authorize('Manage Referensi');
    $pertanyaan = PenilaianPertanyaan::findBySlug($pertanyaan);
    $pertanyaan->moveToEnd();
    return $this->redirectResponse($request, 'Urutan naik');
  }
  /**
   * @param PenilaianPertanyaan    $pertanyaan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($pertanyaan, Request $request)
  {
    $this->authorize('Manage Referensi');
    $pertanyaan = PenilaianPertanyaan::findBySlug($pertanyaan);

    $this->pertanyaan->destroy($pertanyaan);

    return $this->redirectResponse($request, 'Pertanyaan Penilaian telah dihapus!');
  }

  public function activeToggle($pertanyaan)
  {
    $this->authorize('Manage Referensi');
    $pertanyaan = PenilaianPertanyaan::findBySlug($pertanyaan);

    $pertanyaan->update(['active' => !$pertanyaan->active]);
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
        $this->pertanyaan->batchDestroy($ids);

        return $this->redirectResponse($request, 'Pertanyaan Penilaian terpilih telah dihapus!');
        break;
      case 'activate':
        $this->pertanyaan->batchActivate($ids);

        return $this->redirectResponse($request, 'Pertanyaan Penilaian terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->pertanyaan->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Pertanyaan Penilaian terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}