<?php

namespace App\Http\Controllers\Backend\Referensi;

use Gate;
use App\Models\JenisTanggalPelatihan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\JenisTanggalPelatihanRepository;

class JenisTanggalPelatihanController extends BackendController
{
  /**
   * @var JenisTanggalPelatihanRepository
   */
  protected $jenis_tanggal_pelatihan;

  /**
   * Create a new controller instance.
   *
   * @param JenisTanggalPelatihanRepository $jenis_tanggal_pelatihan
   */
  public function __construct(JenisTanggalPelatihanRepository $jenis_tanggal_pelatihan)
  {
    $this->jenis_tanggal_pelatihan = $jenis_tanggal_pelatihan;
  }

  public function all(Request $request)
  {
    return $this->jenis_tanggal_pelatihan->select(['id', 'nama'])->actives()->orderBy('created_at')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->jenis_tanggal_pelatihan
      ->select(['id', 'nama'])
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
  public function search(JenisTanggalPelatihan $jenis_tanggal_pelatihan,Request $request)
  {
    $query = $this->jenis_tanggal_pelatihan->query()->where('active', '1');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_jenis_tanggal_pelatihan.id',
      'ref_jenis_tanggal_pelatihan.nama'
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'ref_jenis_tanggal_pelatihan.nama',
        ],
        [
          'Jenis Tanggal',
        ],
        'jenis_tanggal_pelatihan'
      );
    }

    return $requestSearchQuery->result([
      'ref_jenis_tanggal_pelatihan.id',
      'ref_jenis_tanggal_pelatihan.nama',
      'ref_jenis_tanggal_pelatihan.created_at',
    ]);
  }

  /**
   * @param JenisTanggalPelatihan $jenis_tanggal_pelatihan
   *
   * @return JenisTanggalPelatihan
   */
  public function show(JenisTanggalPelatihan $jenis_tanggal_pelatihan)
  {
    return $jenis_tanggal_pelatihan;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }

    $jenis_tanggal_pelatihan = $this->jenis_tanggal_pelatihan->make([
      'nama' => $request->nama,
    ]);

    $saved = $this->jenis_tanggal_pelatihan->save($jenis_tanggal_pelatihan, $request->input());

    return $saved ? $this->redirectResponse($request, 'Jadwal Pelatihan BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Jadwal Pelatihan GAGAL disimpan!');
  }

  /**
   * @param JenisTanggalPelatihan              $jenis_tanggal_pelatihan
   * @param UpdateJenisTanggalPelatihanRequest $request
   *
   * @return mixed
   */
  public function update(JenisTanggalPelatihan $jenis_tanggal_pelatihan, Request $request)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }

    $jenis_tanggal_pelatihan->fill([
      'nama' => $request->nama,
    ]);

    $saved = $this->jenis_tanggal_pelatihan->save($jenis_tanggal_pelatihan, $request->input());

    return $saved ? $this->redirectResponse($request, 'Jadwal Pelatihan BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Jadwal Pelatihan GAGAL diupdate!');
  }

  /**
   * @param JenisTanggalPelatihan    $jenis_tanggal_pelatihan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(JenisTanggalPelatihan $jenis_tanggal_pelatihan, Request $request)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }

    try {
      $this->jenis_tanggal_pelatihan->destroy($jenis_tanggal_pelatihan);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Jadwal Pelatihan tersebut tidak bisa dihapus! Jika Jadwal Pelatihan tersebut terdapat Peserta Pelatihan maka tidak bisa dihapus.','error');
    }
    return $this->redirectResponse($request, 'Jadwal Pelatihan telah dihapus!');
  }

  public function activeToggle(JenisTanggalPelatihan $jenis_tanggal_pelatihan)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }
    $jenis_tanggal_pelatihan->update(['active' => !$jenis_tanggal_pelatihan->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }

    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->jenis_tanggal_pelatihan->batchDestroy($ids);

        return $this->redirectResponse($request, 'Jadwal Pelatihan terpilih telah dihapus!');
        break;
      case 'activate':
        $this->jenis_tanggal_pelatihan->batchActivate($ids);

        return $this->redirectResponse($request, 'Jadwal Pelatihan terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->jenis_tanggal_pelatihan->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Jadwal Pelatihan terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
