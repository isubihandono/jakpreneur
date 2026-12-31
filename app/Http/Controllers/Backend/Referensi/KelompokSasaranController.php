<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\KelompokSasaran;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\KelompokSasaranRepository;
use App\Models\KelompokSasaranTahapan;

class KelompokSasaranController extends BackendController
{
  /**
   * @var KelompokSasaranRepository
   */
  protected $kelompok_sasaran;

  /**
   * Create a new controller instance.
   *
   * @param KelompokSasaranRepository $kelompok_sasaran
   */
  public function __construct(KelompokSasaranRepository $kelompok_sasaran)
  {
    $this->kelompok_sasaran = $kelompok_sasaran;
  }

  public function all(Request $request)
  {
    return $this->kelompok_sasaran->select(['id', 'nama','jenis_profil','active', 'keterangan','pelatihan_dokumen_id'])->actives()->orderBy('created_at')->get();
  }

  public function byId($id)
  {
    $data = KelompokSasaran::find($id);
    return $data;
  }

  public function byTahapan(Request $request)
  {
    $data = KelompokSasaranTahapan::where('tahapan_id', $request->tahapan)->get();
    return $data ? $data->map(function ($item) {
      return $item->kelompokSasaran;
    }) : [];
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
    $query = $this->kelompok_sasaran->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama',
          'keterangan',
        ],
        [
          'Nama Kelompok Sasaran',
          'Keterangan',
        ],
        'kelompok_sasaran'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'nama',
      'keterangan',
      'active',
      'verifikator',
      'pelatihan_dokumen_id',
      'jenis_profil',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param KelompokSasaran $kelompok_sasaran
   *
   * @return KelompokSasaran
   */
  public function show(KelompokSasaran $kelompok_sasaran)
  {
    return $kelompok_sasaran;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $request->merge(['pelatihan_dokumen_id'=>$request->dokumen['id']]);
    $kelompok_sasaran = $this->kelompok_sasaran->make(
      $request->only(
        'nama',
        'jenis_profil',
        'keterangan',
        'verifikator',
        'pelatihan_dokumen_id'
      )
    );

    $saved = $this->kelompok_sasaran->save($kelompok_sasaran, $request->input());

    return $saved ? $this->redirectResponse($request, 'Kelompok Sasaran BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Kelompok Sasaran GAGAL disimpan!');
  }

  /**
   * @param KelompokSasaran              $kelompok_sasaran
   * @param UpdateKelompokSasaranRequest $request
   *
   * @return mixed
   */
  public function update(KelompokSasaran $kelompok_sasaran, Request $request)
  {
    $this->authorize('Manage Referensi');

    $kelompok_sasaran->fill([
      'nama' => $request->nama,
      'jenis_profil' => $request->jenis_profil,
      'keterangan' => $request->keterangan,
      'verifikator' => $request->verifikator,
      'pelatihan_dokumen_id' => $request->dokumen['id'],
    ]);

    $saved = $this->kelompok_sasaran->save($kelompok_sasaran, $request->input());

    return $saved ? $this->redirectResponse($request, 'Kelompok Sasaran BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Kelompok Sasaran GAGAL diupdate!');
  }

  /**
   * @param KelompokSasaran    $kelompok_sasaran
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(KelompokSasaran $kelompok_sasaran, Request $request)
  {
    $this->authorize('Manage Referensi');

    $this->kelompok_sasaran->destroy($kelompok_sasaran);

    return $this->redirectResponse($request, 'Kelompok Sasaran telah dihapus!');
  }

  public function activeToggle(KelompokSasaran $kelompok_sasaran)
  {
    $this->authorize('Manage Referensi');
    $kelompok_sasaran->update(['active' => !$kelompok_sasaran->active]);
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

        $this->kelompok_sasaran->batchDestroy($ids);

        return $this->redirectResponse($request, 'Kelompok Sasaran terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Referensi');

        $this->kelompok_sasaran->batchActivate($ids);

        return $this->redirectResponse($request, 'Kelompok Sasaran terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Referensi');

        $this->kelompok_sasaran->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Kelompok Sasaran terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
