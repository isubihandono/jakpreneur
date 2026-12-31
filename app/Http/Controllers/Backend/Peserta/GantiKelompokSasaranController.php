<?php

namespace App\Http\Controllers\Backend\Peserta;

use Illuminate\Http\Request;
use App\Models\KelompokSasaran;
use App\Utils\RequestSearchQuery;
use App\Models\GantiKelompokSasaran;
use App\Models\PesertaKelompokSasaran;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\GantiKelompokSasaranRepository;

class GantiKelompokSasaranController extends BackendController
{
  /**
   * @var GantiKelompokSasaranRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param GantiKelompokSasaranRepository $repo
   */
  public function __construct(GantiKelompokSasaranRepository $repo)
  {
    $this->repo = $repo;
  }

  /**
   * daftar kelompok sasaran yang merupakan kelompok sasaran wirausaha
   *
   * @return array
   */
  public function kelompokSasaranPengganti()
  {
    $cari = KelompokSasaran::query()
      // ->actives()
      // ->where("verifikator", config('pkt.verifikator_wirausaha'))
      ->where("id", config('pkt.sasaran_wirausaha'))
      ->get();

    return response()->json($cari);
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
    $skpd_id = optional(optional(auth()->user()->profil)->skpd)->id;
    $query = $this->repo
      ->query()
      ->where('skpd_id', $skpd_id)
      ;

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama_usaha',
          'alamat_usaha',
          'nomor',
          'keterangan',
        ],
        [
          'Nama Usaha',
          'Alamat Usaha',
          'Nomor Izin Usaha',
          'Keterangan',
        ],
        'model'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'pks_id',
      'old_ks_id',
      'new_ks_id',
      'skpd_id',
      'status',
      'tgl_validasi',
      'catatan_validasi',
      'validated_by',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param GantiKelompokSasaran $model
   *
   * @return GantiKelompokSasaran
   */
  public function show($model)
  {
    return GantiKelompokSasaran::findBySlug($model);
  }

  /**
   * @param StoreGantiKelompokSasaranRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');
    $model = $this->repo->make(
      $request->only(
        'pks_id',
        'old_ks_id',
        'new_ks_id',
        'skpd_id',
        'status'
      )
    );

    $saved = $this->repo->save($model, $request->input());

    //@todo kirim notifikasi ke kasatpel/admin skpd

    return $saved ? $this->redirectResponse($request, 'Ganti Kelompok Sasaran BERHASIL disimpan.')
    : $this->redirectResponse($request, 'Ganti Kelompok Sasaran GAGAL disimpan.','error');
  }

  /**
   * @param GantiKelompokSasaran              $model
   * @param UpdateGantiKelompokSasaranRequest $request
   *
   * @return mixed
   */
  public function update($model, Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');
    $model = GantiKelompokSasaran::findBySlug($model);
    if ($request->status == 'disetujui' || $request->status == 'ditolak')
    {
      $request->merge(['tgl_validasi'=>\Carbon\Carbon::now(),'validated_by'=>auth()->user()->id]);
    }
    $model->fill(
      $request->only(
        'new_ks_id',
        'skpd_id',
        'status',
        'tgl_validasi',
        'catatan_validasi',
        'validated_by'
      )
    );

    $saved = $this->repo->save($model, $request->input());

    return $saved ? $this->redirectResponse($request, 'Ganti Kelompok Sasaran BERHASIL disimpan.')
    : $this->redirectResponse($request, 'Ganti Kelompok Sasaran GAGAL disimpan.','error');

  }

  /**
   * @param GantiKelompokSasaran    $model
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($model, Request $request)
  {
    $model = GantiKelompokSasaran::findBySlug($model);
    $this->repo->destroy($model);

    return $this->redirectResponse($request, 'Ganti Kelompok Sasaran telah dihapus!');
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');

    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->repo->batchDestroy($ids);

        return $this->redirectResponse($request, 'Ganti Kelompok Sasaran terpilih telah dihapus!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
