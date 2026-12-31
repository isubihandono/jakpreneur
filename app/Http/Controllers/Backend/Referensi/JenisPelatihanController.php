<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\JenisPelatihan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\JenisPelatihanRepository;

class JenisPelatihanController extends BackendController
{
  /**
   * @var JenisPelatihanRepository
   */
  protected $jenis_pelatihan;

  /**
   * Create a new controller instance.
   *
   * @param JenisPelatihanRepository $jenis_pelatihan
   */
  public function __construct(JenisPelatihanRepository $jenis_pelatihan)
  {
    $this->jenis_pelatihan = $jenis_pelatihan;
  }

  public function all(Request $request)
  {
    return $this->jenis_pelatihan->select(['id', 'skpd_id', 'nama', 'keterangan'])->actives()->orderBy('created_at')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->jenis_pelatihan
      ->select(['id', 'skpd_id', 'nama'])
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
    $query = $this->jenis_pelatihan->query()
      ->join('ref_skpd', 'ref_skpd.id', '=', 'skpd_id');

    if (auth()->user()->isAdminSkpd()) {
      $skpd = optional(auth()->user()->profil)->skpd;
      $query = $query->where('skpd_id', optional($skpd)->id);
    }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_jenis_pelatihan.nama',
      'ref_jenis_pelatihan.keterangan'
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'ref_skpd.nama',
          'ref_jenis_pelatihan.nama',
          'ref_jenis_pelatihan.keterangan',
        ],
        [
          'Nama SKPD',
          'Nama Jenis Pelatihan',
          'Keterangan',
        ],
        'jenis_pelatihan'
      );
    }

    return $requestSearchQuery->result([
      'ref_jenis_pelatihan.id',
      'skpd_id',
      'ref_jenis_pelatihan.nama',
      'ref_jenis_pelatihan.active',
      'ref_jenis_pelatihan.created_at',
    ]);
  }

  /**
   * @param JenisPelatihan $jenis_pelatihan
   *
   * @return JenisPelatihan
   */
  public function show(JenisPelatihan $jenis_pelatihan)
  {
    return $jenis_pelatihan;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi SKPD');

    $jenis_pelatihan = $this->jenis_pelatihan->make([
      'skpd_id' => $request->skpd['id'],
      'nama' => $request->nama,
      'keterangan' => $request->keterangan,
      'validator' => $request->validator
    ]);

    $saved = $this->jenis_pelatihan->save($jenis_pelatihan, $request->input());

    return $saved ? $this->redirectResponse($request, 'Jenis Pelatihan BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Jenis Pelatihan GAGAL disimpan!');
  }

  /**
   * @param JenisPelatihan              $jenis_pelatihan
   * @param UpdateJenisPelatihanRequest $request
   *
   * @return mixed
   */
  public function update(JenisPelatihan $jenis_pelatihan, Request $request)
  {
    $this->authorize('Manage Referensi SKPD');

    $jenis_pelatihan->fill([
      'skpd_id' => $request->skpd['id'],
      'nama' => $request->nama,
      'keterangan' => $request->keterangan,
      'validator' => $request->validator
    ]);

    $saved = $this->jenis_pelatihan->save($jenis_pelatihan, $request->input());

    return $saved ? $this->redirectResponse($request, 'Jenis Pelatihan BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Jenis Pelatihan GAGAL diupdate!');
  }

  /**
   * @param JenisPelatihan    $jenis_pelatihan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(JenisPelatihan $jenis_pelatihan, Request $request)
  {
    $this->authorize('Manage Content');

    $this->jenis_pelatihan->destroy($jenis_pelatihan);

    return $this->redirectResponse($request, 'Jenis Pelatihan telah dihapus!');
  }

  public function activeToggle(JenisPelatihan $jenis_pelatihan)
  {
    $this->authorize('Manage Content');
    $jenis_pelatihan->update(['active' => !$jenis_pelatihan->active]);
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
        $this->authorize('Manage Content');

        $this->jenis_pelatihan->batchDestroy($ids);

        return $this->redirectResponse($request, 'Jenis Pelatihan terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Content');

        $this->jenis_pelatihan->batchActivate($ids);

        return $this->redirectResponse($request, 'Jenis Pelatihan terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Content');

        $this->jenis_pelatihan->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Jenis Pelatihan terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
