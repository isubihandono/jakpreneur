<?php

namespace App\Http\Controllers\Backend\Fasilitas;

use App\Http\Controllers\Backend\BackendController;
use Illuminate\Http\Request;
use App\Models\FasilitasLaporanKeuangan;
use App\Repositories\Contracts\FasilitasLaporanKeuanganRepository;
use App\Utils\RequestSearchQuery;

class FasilitasLaporanKeuanganController extends BackendController
{
    /**
   * This Call Function Fasilitas Repository
   *
   * @var FasilitasLaporanKeuanganRepository
   */
    protected $fasilitasLaporanKeuangan;

    public function __construct(FasilitasLaporanKeuanganRepository $fasilitasLaporanKeuangan)
    {
      $this->fasilitasLaporanKeuangan = $fasilitasLaporanKeuangan;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function frontEnd()
    {
      $data = FasilitasLaporanKeuangan::orderBy('urutan_id', 'ASC')->get();

      return json_encode($data);
    }

    public function index(Request $request)
    {
      $query = FasilitasLaporanKeuangan::orderBY('created_at', 'DESC');

      $requestSearchQuery = new RequestSearchQuery($request, $query);

      return $requestSearchQuery->result([
        'id',
        'title',
        'sub_title',
        'urutan_id',
        'description',
        'active',
        'link'
      ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      $this->authorize('Manage Content');
      // dd($request);
      $laporanKeuangan = $this->fasilitasLaporanKeuangan->make(
        $request->only(
          'title',
          'sub_title',
          'urutan_id',
          'description',
          'active',
          'link'
        )
      );
      // dd($perizinan);

      $this->fasilitasLaporanKeuangan->saveLaporanKeuangan($laporanKeuangan, $request->input(), $request->file('image'));

      return $this->redirectResponse($request, 'Fasilitas Laporan Keuangan Berhasil Disimpan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($keuangan)
    {
      $this->authorize('Manage Content');
      //  dd($perizinan);
      $laporanKeuangan = FasilitasLaporanKeuangan::findBySlugOrFail($keuangan);
       return $laporanKeuangan;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $keuangan)
    {
      $this->authorize('Manage Content');
      $keuangan = FasilitasLaporanKeuangan::findBySlug($keuangan);

       $laporanKeuangan = $this->fasilitasLaporanKeuangan->make(
        $request->only(
          'title',
          'sub_title',
          'urutan_id',
          'description',
          'active',
          'link'
        )
      );

      $this->fasilitasLaporanKeuangan->saveLaporanKeuangan($laporanKeuangan, $request->input(), $request->file('image'));
      return $this->redirectResponse($request, 'Fasilitas Laporan Keuangan Berhasil Diperbaharui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyLaporanKeuangan($keuangan, Request $request)
    {
      $this->authorize('Manage Content');
      $laporanKeuangan = FasilitasLaporanKeuangan::findBySlugOrFail($keuangan);

      $this->fasilitasLaporanKeuangan->destroyLaporanKeuangan($laporanKeuangan);

      return $this->redirectResponse($request, 'Fasilitas Laporan Keuangan Berhasil DiHapus!');
    }

    public function batchActionLaporanKeuangan(Request $request)
    {
      $this->authorize('Manage Content');
      $action = $request->get('action');
      $ids = $request->get('ids');

      switch ($action) {
        case 'destroy':
          $this->authorize('Manage Content');

          $this->slides->batchDestroyLaporanKeuangan($ids);

          return $this->redirectResponse($request, 'Fasilitas Laporan Keuangan terpilih telah dihapus!');
          break;
        case 'activate':
          $this->authorize('Manage Content');

          $this->slides->batchActivateLaporanKeuangan($ids);

          return $this->redirectResponse($request, 'Fasilitas Laporan Keuangan terpilih telah diaktifkan.');
          break;
        case 'deactivate':
          $this->authorize('Manage Content');

          $this->slides->batchDeactivateLaporanKeuangan($ids);

          return $this->redirectResponse($request, 'Fasilitas Laporan Keuangan terpilih telah dinonaktifkan.');
          break;
      }

      return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
    }

    public function activeToggleLaporanKeuangan($keuangan)
    {
      $this->authorize('Manage Content');

      $laporanKeuangan = FasilitasLaporanKeuangan::findBySlugOrFail($keuangan);

      $laporanKeuangan->update(['active' => !$laporanKeuangan->active]);
    }
}
