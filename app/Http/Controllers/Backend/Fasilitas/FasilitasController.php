<?php

namespace App\Http\Controllers\Backend\Fasilitas;

use App\Http\Controllers\Backend\BackendController;
use Illuminate\Http\Request;
use App\Models\Fasilitas;
use App\Repositories\Contracts\FasilitasRepository;
use App\Utils\RequestSearchQuery;

class FasilitasController extends BackendController
{
  /**
   * This Call Function Fasilitas Repository
   *
   * @var FasilitasRepository
   */
    protected $fasilitas;

    public function __construct(FasilitasRepository $fasilitas)
    {
      $this->fasilitas = $fasilitas;
    }

    public function index(Request $request)
    {
      $pinned = Fasilitas::where('urutan_id', 1)->get();

      $side = Fasilitas::where('urutan_id', 2)->get();

      $footer = Fasilitas::where('urutan_id', 3)->get();
      return [
        'pinned' => $pinned,
        'side' => $side,
        'footer' => $footer,
      ];
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function searchFasilitasPerizinan(Request $request)
    {
        $query = Fasilitas::orderBY('created_at', 'DESC');

        $requestSearchQuery = new RequestSearchQuery($request, $query);

        return $requestSearchQuery->result([
          'id',
          'title',
          'urutan_id',
          'description',
          'active',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function storePerizinan(Request $request)
    {
      $this->authorize('Manage Content');
      $perizinan = $this->fasilitas->make(
        $request->only(
          'title',
          'urutan_id',
          'description',
          'active'
        )
      );
      $this->fasilitas->savePerizinan($perizinan, $request->input(), $request->file('image'));

      return $this->redirectResponse($request, 'Fasilitas Perizinan Berhasil Disimpan.');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updatePerizinan($perizinan, Request $request)
    {
      $this->authorize('Manage Content');
      $perizinan = Fasilitas::findBySlugOrFail($perizinan);

      $perizinan->fill(
        $request->only(
          'title',
          'urutan_id',
          'description',
          'active'
        )
      );
      $this->fasilitas->savePerizinan($perizinan, $request->input(), $request->file('image'));
      return $this->redirectResponse($request, 'Fasilitas Perizinan Berhasil Diperbaharui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

     public function showPerizinan($perizinan)
     {
      $this->authorize('Manage Content');
      //  dd($perizinan);
      $fasilitas = Fasilitas::findBySlugOrFail($perizinan);
       return $fasilitas;
     }

     public function tampilkanPerizinan($perizinan)
     {

      //  dd($perizinan);
      $fasilitas = Fasilitas::findBySlugOrFail($perizinan);
       return $fasilitas;
     }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyPerizinan($perizinan, Request $request)
    {
      $this->authorize('Manage Content');
      $perizinan = Fasilitas::findBySlug($perizinan);

      $this->fasilitas->destroyPerizinan($perizinan);

      return $this->redirectResponse($request, 'Fasilitas Perizinan Berhasil DiHapus!');
    }

    public function batchActionPerizinan(Request $request)
    {
      $this->authorize('Manage Content');
      $action = $request->get('action');
      $ids = $request->get('ids');

      switch ($action) {
        case 'destroy':
          $this->authorize('Manage Content');

          $this->slides->batchDestroyPerizinan($ids);

          return $this->redirectResponse($request, 'Fasilitas Perizinan terpilih telah dihapus!');
          break;
        case 'activate':
          $this->authorize('Manage Content');

          $this->slides->batchActivatePerizinan($ids);

          return $this->redirectResponse($request, 'Fasilitas Perizinan terpilih telah diaktifkan.');
          break;
        case 'deactivate':
          $this->authorize('Manage Content');

          $this->slides->batchDeactivatePerizinan($ids);

          return $this->redirectResponse($request, 'Fasilitas Perizinan terpilih telah dinonaktifkan.');
          break;
      }

      return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
    }

    public function activeTogglePerizinan($perizinan)
    {
      $this->authorize('Manage Content');

      $perizinan = Fasilitas::findBySlug($perizinan);

      $perizinan->update(['active' => !$perizinan->active]);
    }
}