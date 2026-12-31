<?php

namespace App\Http\Controllers\Backend\Rekrutmen;

use App\Models\TahapanSeleksi;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\TahapanSeleksiRepository;
use App\Http\Controllers\Backend\BackendController;

class TahapanSeleksiController extends BackendController
{
  /**
   * @var TahapanSeleksiRepository
   */
  protected $tahapans;

  /**
   * Create a new controller instance.
   *
   * @param TahapanSeleksiRepository $tahapans
   */
  public function __construct(TahapanSeleksiRepository $tahapans)
  {
    $this->tahapans = $tahapans;
  }

  public function all()
  {
    return $this->tahapans->select([
      'id',
      'nama',
      'urutan',
      'keterangan',
      'tgl_mulai',
      'tgl_selesai',
      'tgl_pengumuman',
    ])->actives()->orderBy('urutan', 'asc')->get();
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->tahapans->select(['id', 'urutan', 'nama', 'keterangan', 'active'])->actives();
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
    $query = $this->tahapans->query()->orderBy('urutan', 'ASC');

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
      'urutan',
      'nama',
      'keterangan',
      'tgl_mulai',
      'tgl_selesai',
      'tgl_pengumuman',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param TahapanSeleksi $tahapan
   *
   * @return TahapanSeleksi
   */
  public function show(TahapanSeleksi $record)
  {
    return $record;
  }

  public function tahap($urutan)
  {
    return $this->tahapans->query()->where('urutan', decrypt_hashid($urutan))->first();
  }

  /**
   * @param StoreTahapanSeleksiRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $record = $this->tahapans->make(
      $request->only(
        'nama',
        'keterangan',
        'tgl_mulai',
        'tgl_selesai',
        'tgl_pengumuman',
        'active'
      )
    );

    $this->tahapans->save($record, $request->input());

    return $this->redirectResponse($request, 'Tahapan Seleksi berhasil disimpan.');
  }

  /**
   * @param TahapanSeleksi              $tahapan
   * @param UpdateTahapanSeleksiRequest $request
   *
   * @return mixed
   */
  public function update(TahapanSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD') || $this->authorize('Manage Referensi');

    $record->fill(
      $request->only(
        'nama',
        'keterangan',
        'tgl_mulai',
        'tgl_selesai',
        'tgl_pengumuman',
        'active'
      )
    );

    $this->tahapans->save($record, $request->input());

    return $this->redirectResponse($request, 'Tahapan Seleksi berhasil diupdate.');
  }

  /**
   * @param TahapanSeleksi    $tahapan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(TahapanSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD') || $this->authorize('Manage Referensi');

    $this->tahapans->destroy($record);

    return $this->redirectResponse($request, 'Tahapan Seleksi telah dihapus!');
  }

  public function activeToggle(TahapanSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD') || $this->authorize('Manage Referensi');
    $record->update(['active' => !$record->active]);
    return $this->redirectResponse($request, 'Tahapan Seleksi active toggle');
  }

  public function up(TahapanSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD') || $this->authorize('Manage Referensi');
    $record->moveOrderUp();
    return $this->redirectResponse($request, 'Urutan naik');
  }

  public function down(TahapanSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD') || $this->authorize('Manage Referensi');
    $record->moveOrderDown();
    return $this->redirectResponse($request, 'Urutan turun');
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD') || $this->authorize('Manage Referensi');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->tahapans->batchDestroy($ids);

        return $this->redirectResponse($request, 'Tahapan Seleksi terpilih telah dihapus!');
        break;
      case 'activate':
        $this->tahapans->batchActivate($ids);

        return $this->redirectResponse($request, 'Tahapan Seleksi terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->tahapans->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Tahapan Seleksi terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
