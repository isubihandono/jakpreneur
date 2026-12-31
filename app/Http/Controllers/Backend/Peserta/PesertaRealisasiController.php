<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Models\PesertaRealisasiTahapan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PesertaRealisasiTahapanRepository;

class PesertaRealisasiController extends BackendController
{
  /**
   * @var PesertaRealisasiTahapanRepository
   */
  protected $peserta_realisasi;

  /**
   * Create a new controller instance.
   *
   * @param PesertaRealisasiTahapanRepository $peserta_realisasi
   */
  public function __construct(PesertaRealisasiTahapanRepository $peserta_realisasi)
  {
    $this->peserta_realisasi = $peserta_realisasi;
  }

  public function all(Request $request)
  {
    return $this->peserta_realisasi->select(['id', 'lokasi', 'nama', 'keterangan'])->actives()->orderBy('created_at')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->peserta_realisasi
      ->select([
        'id',
        'jenis_pelatihan_id',
        'pelatihan_dokumen_id',
        'lokasi',
        'nama',
        'active',
        'created_at',
      ])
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
    $query = $this->peserta_realisasi->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
      'lokasi',
      'keterangan'
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama',
          'lokasi',
          'keterangan',
        ],
        [
          'Nama PesertaRealisasiTahapan',
          'Lokasi PesertaRealisasiTahapan',
          'Keterangan',
        ],
        'pelatihan'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'jenis_pelatihan_id',
      'pelatihan_dokumen_id',
      'lokasi',
      'nama',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param PesertaRealisasiTahapan $peserta_realisasi
   *
   * @return PesertaRealisasiTahapan
   */
  public function show($peserta_realisasi)
  {
    return PesertaRealisasiTahapan::findBySlug($peserta_realisasi);
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    // $this->authorize('Input Aktifitas Tahapan Sendiri');

    // [
    //   'peserta_tahapan_id' => $request->peserta_tahapan_id,
    //   'aktifitas_tahapan_id' => $request->aktifitas_tahapan_id,
    //   'rencana' => $request->rencana,
    //   'realisasi' => $request->realisasi,
    //   'keterangan' => $request->keterangan,
    //   'status' => $request->status
    // ]

    if ($request->selesai) {
      $request->merge(['status' => 'selesai']);
    }

    $peserta_realisasi = $this->peserta_realisasi->make(
      $request->only(
        'peserta_tahapan_id',
        'aktifitas_tahapan_id',
        'rencana',
        'realisasi',
        'keterangan',
        'status',
        'selesai'
      )
    );

    $saved = $this->peserta_realisasi->save($peserta_realisasi, $request->input(), $request->file('upload'));

    return $saved ? $this->redirectResponse($request, 'Aktifitas Peserta BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Aktifitas Peserta GAGAL disimpan!', 'error');
  }

  /**
   * @param PesertaRealisasiTahapan              $peserta_realisasi
   * @param UpdatePesertaRealisasiTahapanRequest $request
   *
   * @return mixed
   */
  public function update($peserta_realisasi, Request $request)
  {
    // $this->authorize('Input Aktifitas Tahapan Sendiri');
    $peserta_realisasi = PesertaRealisasiTahapan::findBySlug($peserta_realisasi);
    if ($request->selesai) {
      $request->merge(['status' => 'selesai']);
    }

    $peserta_realisasi->fill(
      $request->only(
        'rencana',
        'realisasi',
        'keterangan',
        'status',
        'selesai'
      )
    );

    $saved = $this->peserta_realisasi->save($peserta_realisasi, $request->input(), $request->file('upload'));

    return $saved ? $this->redirectResponse($request, 'Aktifitas Peserta BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Aktifitas Peserta GAGAL diupdate!', 'error');
  }

  /**
   * @param PesertaRealisasiTahapan    $peserta_realisasi
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($peserta_realisasi, Request $request)
  {
    $this->authorize('Input Aktifitas Tahapan Sendiri');
    $peserta_realisasi = PesertaRealisasiTahapan::findBySlug($peserta_realisasi);
    $this->peserta_realisasi->destroy($peserta_realisasi);

    return $this->redirectResponse($request, 'Aktifitas Peserta telah dihapus!');
  }

  public function activeToggle(PesertaRealisasiTahapan $peserta_realisasi)
  {
    $this->authorize('Input Aktifitas Tahapan Sendiri');
    $peserta_realisasi->update(['active' => !$peserta_realisasi->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Input Aktifitas Tahapan Sendiri');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->peserta_realisasi->batchDestroy($ids);

        return $this->redirectResponse($request, 'Aktifitas Peserta terpilih telah dihapus!');
        break;
      case 'activate':
        $this->peserta_realisasi->batchActivate($ids);

        return $this->redirectResponse($request, 'Aktifitas Peserta terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->peserta_realisasi->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Aktifitas Peserta terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
