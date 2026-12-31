<?php

namespace App\Http\Controllers\Backend\Pendamping;

use App\Models\PenilaianPendamping;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\PenilaianPendampingRepository;
use App\Http\Controllers\Backend\BackendController;
use App\Models\PendampingHistori;

class PenilaianPendampingController extends BackendController
{
  /**
   * @var PenilaianPendampingRepository
   */
  protected $record;

  /**
   * Create a new controller instance.
   *
   * @param PenilaianPendampingRepository $record
   */
  public function __construct(PenilaianPendampingRepository $record)
  {
    $this->penilaian = $record;
  }

  public function all($record)
  {
    $record = PendampingHistori::findBySlug($record);
    if ($record) abort(403, 'Data yang dimaksud tidak ada!');
    return $this->penilaian->select([
      'id',
      'pendamping_id',
      'pertanyaan_id',
      'histori_id',
      'nilai',
      'catatan',
      'penilai_id',
    ])->orderBy('created_at', 'asc')->get();
  }

  public function searchAll($record)
  {
    $record = PendampingHistori::findBySlug($record);
    if ($record) abort(403, 'Data yang dimaksud tidak ada!');
    $cari = $this->penilaian
      ->query()
      ->where("histori_id", $record->id);

    return [
      'items' => $cari->get(),
    ];
  }

  /**
   * Show the application dashboard.
   *
   * @param PendampingHistori $record
   * @param Request $request
   *
   * @throws \Exception
   *
   * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
   */
  public function search($record, Request $request)
  {
    $record = PendampingHistori::findBySlug($record);
    if ($record) abort(403, 'Data yang dimaksud tidak ada!');
    $query = $this->penilaian->query()->where('histori_id', $record->id)->orderBy('created_at', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'id',
          'nilai',
        ],
        [
          'ID',
          'nilai',
        ],
        'penilaian'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'pendamping_id',
      'pertanyaan_id',
      'histori_id',
      'nilai',
      'catatan',
      'penilai_id',
      'created_at',
    ]);
  }

  /**
   * @param PenilaianPendamping $record
   *
   * @return PenilaianPendamping
   */
  public function show($record)
  {
    $record = PenilaianPendamping::findBySlug($record);
    return $record;
  }

  /**
   * Data penilaian per histori
   *
   * @param [type] $record
   * @return void
   */
  public function showPenilaian($record)
  {
    $record = PendampingHistori::findBySlug($record);
    if (!$record) abort(403, 'Data yang anda maksud tidak ada!');
    $penilaian = $this->penilaian->getPenilaianPendamping($record);

    return $penilaian;
  }

  /**
   * @param StorePenilaianPendampingRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Pendamping SKPD');

    $request->merge(['penilai_id' => auth()->user()->id]);
    $record = $this->penilaian->make(
      $request->only(
        'pendamping_id',
        'pertanyaan_id',
        'histori_id',
        'nilai',
        'catatan',
        'penilai_id'
      )
    );

    $this->penilaian->save($record, $request->input());

    return $this->redirectResponse($request, 'Penilaian berhasil disimpan.');
  }

  public function storePenilaian($record, Request $request)
  {
    $this->authorize('Manage Pendamping SKPD');
    $record = PendampingHistori::findBySlug($record);
    $penilaian = collect($request->except(['catatan']));
    $out = $penilaian->map(function ($item) use ($record, $request) {
      $data = PenilaianPendamping::firstOrNew([
        'pertanyaan_id' => $item['pertanyaan_id'],
        'histori_id' => $record->id,
      ]);
      $data->fill([
        'pendamping_id' => $record->pendamping_id,
        'nilai' => $item['nilai'],
        'catatan' => $request->catatan,
        'penilai_id' => auth()->user()->id,
      ]);
      $data->save();
      // $saved = $this->penilaian->save($in, $request->input());
      return $data;
    });

    return $this->redirectResponse($request, 'Penilaian berhasil disimpan.', 'success', $out);
  }

  /**
   * @param PenilaianPendamping              $record
   * @param UpdatePenilaianPendampingRequest $request
   *
   * @return mixed
   */
  public function update($record, Request $request)
  {
    $this->authorize('Manage Pendamping SKPD');

    $record = PenilaianPendamping::findBySlug($record);
    $request->merge(['penilai_id' => auth()->user()->id]);
    $record->fill(
      $request->only(
        'pendamping_id',
        'pertanyaan_id',
        'histori_id',
        'nilai',
        'catatan',
        'penilai_id'
      )
    );

    $this->penilaian->save($record, $request->input());

    return $this->redirectResponse($request, 'Penilaian berhasil diupdate.');
  }

  /**
   * @param PenilaianPendamping    $record
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($record, Request $request)
  {
    $this->authorize('Manage Pendamping SKPD');
    $record = PenilaianPendamping::findBySlug($record);

    $this->penilaian->destroy($record);

    return $this->redirectResponse($request, 'Penilaian telah dihapus!');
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
        $this->pertanyaan->batchDestroy($ids);

        return $this->redirectResponse($request, 'Penilaian terpilih telah dihapus!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
