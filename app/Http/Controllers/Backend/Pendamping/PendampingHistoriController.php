<?php

namespace App\Http\Controllers\Backend\Pendamping;

use Illuminate\Http\Request;
use App\Models\ProfilPendamping;
use App\Models\PendampingHistori;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PendampingHistoriRepository;

class PendampingHistoriController extends BackendController
{
  /**
   * @var PendampingHistoriRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param PendampingHistoriRepository $repo
   */
  public function __construct(PendampingHistoriRepository $repo)
  {
    $this->repo = $repo;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->repo->query();
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
  }

  public function searchAll($record, Request $request)
  {
    $record = ProfilPendamping::findBySlug($record);
    // $query = $request->get('q');
    if (!$record) return ['items' => null];  //bisa jadi ini direquest dengan id peserta jadi gak dapat
    $cari = $this->repo
      ->select([
        'id',
        'pendamping_id',
        'kasatpel_id',
        'tgl_mulai',
        'tgl_selesai',
        'kode_skpd',
        'keterangan',
        'inputer_id',
        'created_at',
      ])
      ->where('pendamping_id', $record->id);
    // ->where("nama", 'like', "%$query%");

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
  public function search($record, Request $request)
  {
    $record = ProfilPendamping::findBySlug($record);

    $query = $this->repo->query()->where('pendamping_id', $record->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'keterangan',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'tgl_mulai',
          'tgl_selesai',
          'kode_skpd',
          'keterangan',
        ],
        [
          'Tanggal Mulai',
          'Tanggal Selesai',
          'SKPD',
          'Keterangan',
        ],
        'histori_pendamping'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'pendamping_id',
      'kasatpel_id',
      'tgl_mulai',
      'tgl_selesai',
      'kode_skpd',
      'keterangan',
      'inputer_id',
      'created_at',
    ]);
  }

  /**
   * @param PendampingHistori $repo
   *
   * @return PendampingHistori
   */
  public function show($record)
  {
    $record = PendampingHistori::findBySlug($record);
    return $record;
  }

  /**
   * @param StorePendampingHistoriRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Pendamping SKPD');

    $record_id = auth()->user()->profil->id;
    $jenis_dokumen_id = $request->jenis_dokumen['id'];
    $nama_dokumen = empty($request->nama) ? $request->jenis_dokumen['nama'] : $request->nama;
    $request->merge(['pendamping_id' => $record_id, 'jenis_dokumen_id' => $jenis_dokumen_id, 'nama' => $nama_dokumen]);
    $record = $this->repo->make(
      $request->only(
        'pendamping_id',
        'kasatpel_id',
        'tgl_mulai',
        'tgl_selesai',
        'kode_skpd',
        'keterangan',
        'inputer_id'
      )
    );

    $this->repo->save($record, $request->input(), $request->file('file'));

    return $this->redirectResponse($request, 'Dokumen berhasil disimpan.');
  }

  /**
   * @param PendampingHistori              $repo
   * @param UpdatePendampingHistoriRequest $request
   *
   * @return mixed
   */
  public function update($record, Request $request)
  {
    $this->authorize('Manage Pendamping SKPD');

    $record = PendampingHistori::findBySlug($record);

    $jenis_dokumen_id = $request->jenis_dokumen['id'];
    $nama_dokumen = empty($request->nama) ? $request->jenis_dokumen['nama'] : $request->nama;
    $request->merge(['jenis_dokumen_id' => $jenis_dokumen_id, 'nama' => $nama_dokumen]);
    $record->fill(
      $request->only('jenis_dokumen_id', 'nama', 'keterangan')
    );

    $this->repo->save($record, $request->input(), $request->file('file'));

    return $this->redirectResponse($request, 'Data berhasil diupdate.');
  }

  /**
   * @param PendampingHistori    $repo
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($record, Request $request)
  {
    $this->authorize('Manage Pendamping SKPD');

    $record = PendampingHistori::findBySlug($record);

    $this->repo->destroy($record);

    return $this->redirectResponse($request, 'Data telah dihapus!');
  }

  public function activeToggle($record)
  {
    $this->authorize('Manage Pendamping SKPD');

    $record = PendampingHistori::findBySlug($record);

    $record->update(['active' => !$record->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Pendamping SKPD');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->repo->batchDestroy($ids);

        return $this->redirectResponse($request, 'Dokumen terpilih telah dihapus!');
        break;
      case 'activate':
        $this->repo->batchActivate($ids);

        return $this->redirectResponse($request, 'Dokumen terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->repo->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Dokumen terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
