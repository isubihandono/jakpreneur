<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\KodePos;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;

class KodePosController extends BackendController
{

  public function searchAll(Request $request)
  {
    $query = strtoupper($request->get('q'));
    $cari = KodePos::select(['id','kode_pos', 'nama_kel'])
                    ->where("kode_pos", 'like', "%$query%")
                    ->orWhere("nama_kel", 'like', "%$query%");

    return [
      'items' => $cari->get(),
    ];
  }

  // /**
  //  * Show the application dashboard.
  //  *
  //  * @param Request $request
  //  *
  //  * @throws \Exception
  //  *
  //  * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
  //  */
  // public function search(Request $request)
  // {
  //   $query = $this->skpds->query()->orderBy('kode', 'ASC');

  //   $requestSearchQuery = new RequestSearchQuery($request, $query, [
  //     'kode',
  //     'nama',
  //   ]);

  //   if ($request->get('exportData')) {
  //     return $requestSearchQuery->export(
  //       [
  //         'kode',
  //         'nama',
  //       ],
  //       [
  //         'Kode Unit',
  //         'Nama',
  //       ],
  //       'skpd'
  //     );
  //   }

  //   return $requestSearchQuery->result([
  //     'id',
  //     'kode',
  //     'nama',
  //     'is_skpd',
  //     'is_ukpd',
  //     'is_uke',
  //     'wilayah',
  //     'bidang',
  //     'komisi',
  //     'kepala_nama',
  //     'kepala_nip',
  //     'active',
  //     'created_at',
  //   ]);
  // }

  // /**
  //  * @param KodePos $skpd
  //  *
  //  * @return KodePos
  //  */
  // public function show(KodePos $skpd)
  // {
  //   return $skpd;
  // }

  // /**
  //  * @param StoreKodePosRequest $request
  //  *
  //  * @return mixed
  //  */
  // public function store(Request $request)
  // {
  //   $this->authorize('Manage Referensi');

  //   $skpd = $this->skpds->make(
  //     $request->only(
  //       'kode',
  //       'nama',
  //       'is_skpd',
  //       'is_ukpd',
  //       'is_uke',
  //       'wilayah',
  //       'bidang',
  //       'komisi',
  //       'alamat',
  //       'kepala_nama',
  //       'kepala_nip'
  //     )
  //   );

  //   $this->skpds->save($skpd, $request->input());

  //   return $this->redirectResponse($request, 'KodePos berhasil disimpan.');
  // }

  // /**
  //  * @param KodePos              $skpd
  //  * @param UpdateKodePosRequest $request
  //  *
  //  * @return mixed
  //  */
  // public function update(KodePos $skpd, Request $request)
  // {
  //   $this->authorize('Manage Referensi');

  //   $skpd->fill(
  //     $request->only(
  //       'kode',
  //       'nama',
  //       'is_skpd',
  //       'is_ukpd',
  //       'is_uke',
  //       'wilayah',
  //       'bidang',
  //       'komisi',
  //       'alamat',
  //       'kepala_nama',
  //       'kepala_nip'
  //     )
  //   );

  //   $this->skpds->save($skpd, $request->input());

  //   return $this->redirectResponse($request, 'KodePos berhasil diupdate.');
  // }

  // /**
  //  * @param KodePos    $skpd
  //  * @param Request $request
  //  *
  //  * @return mixed
  //  */
  // public function destroy(KodePos $skpd, Request $request)
  // {
  //   $this->authorize('Manage Referensi');

  //   $this->skpds->destroy($skpd);

  //   return $this->redirectResponse($request, 'KodePos telah dihapus!');
  // }

  // public function activeToggle(KodePos $skpd)
  // {
  //   $this->authorize('Manage Referensi');
  //   $skpd->update(['active' => !$skpd->active]);
  // }

  // /**
  //  * @param \Illuminate\Http\Request $request
  //  *
  //  * @return array|\Illuminate\Http\RedirectResponse
  //  */
  // public function batchAction(Request $request)
  // {
  //   $action = $request->get('action');
  //   $ids = $request->get('ids');

  //   switch ($action) {
  //     case 'destroy':
  //       $this->authorize('Manage Referensi');

  //       $this->skpds->batchDestroy($ids);

  //       return $this->redirectResponse($request, 'KodePos terpilih telah dihapus!');
  //       break;
  //     case 'activate':
  //       $this->authorize('Manage Referensi');

  //       $this->skpds->batchActivate($ids);

  //       return $this->redirectResponse($request, 'KodePos terpilih telah diaktifkan.');
  //       break;
  //     case 'deactivate':
  //       $this->authorize('Manage Referensi');

  //       $this->skpds->batchDeactivate($ids);

  //       return $this->redirectResponse($request, 'KodePos terpilih telah dinonaktifkan.');
  //       break;
  //   }

  //   return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  // }
}
