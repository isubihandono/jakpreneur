<?php

namespace App\Http\Controllers\Backend\Kpi;

use Illuminate\Http\Request;
use App\Models\KpiPertanyaan;
use App\Utils\RequestSearchQuery;
use App\Models\KpiPertanyaanDetail;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\KpiPertanyaanRepository;


class KPIPertanyaanController extends BackendController
{
  /**
   * @var KpiPertanyaanRepository
   */
    protected $kpipertanyaan;


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

     /**
     * Create a new controller instance.
     *
     * @param KpiPertanyaanRepository $kpipertanyaan
     */

    public function __construct(KpiPertanyaanRepository $kpipertanyaan)
    {
      $this->kpipertanyaan = $kpipertanyaan;
    }


    public function index(Request $request)
    {

      $query = $this->kpipertanyaan->query()->orderBy('id', 'ASC');

      $requestSearchQuery = new RequestSearchQuery($request, $query);

      if ($request->get('exportData')) {
        return $requestSearchQuery->export(
          [
            'id',
            'indikator',
            'active',
          ],
          [
            'ID',
            'Indikator',
            'Aktif',
          ],
          'indikator'
        );
      }

      return $requestSearchQuery->result([
        'id',
        'indikator',
        'active',
        'created_at',
      ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      $this->authorize('Manage Kpi Indikator');

      $kpipertanyaan = $this->kpipertanyaan->make(
        $request->only(
          'indikator',
          'active'
        )
      );

      $this->kpipertanyaan->save($kpipertanyaan, $request->input());

      return $this->redirectResponse($request, 'Pertanyaan Penilaian berhasil disimpan.');
    }

    public function storePertanyaan(Request $request)
    {
      // dd($request);
      $this->authorize('Manage Kpi Indikator');

      $detail = KpiPertanyaanDetail::make(
        $request->only(
          'ref_kpi_pertanyaan_id',
          'kpi',
          'bobot_kpi'
        )
      );

      $this->kpipertanyaan->savePertanyaan($detail, $request->input());

      return $this->redirectResponse($request, 'Pertanyaan Penilaian berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($indikator)
    {
        $kpipertanyaan = KpiPertanyaan::findBySlug($indikator);
        return $kpipertanyaan;
    }

    public function showPertanyaan($indikator)
    {


      $find = KpiPertanyaan::findBySlug($indikator);
      // dd($kpipertanyaanDetail);
      // return $kpipertanyaanDetail;

      $kpipertanyaanDetail = KpiPertanyaanDetail::select('ref_kpi_pertanyaan_detail.*', 'ref_kpi_pertanyaan.indikator')
                            ->join('ref_kpi_pertanyaan', 'ref_kpi_pertanyaan.id', '=', 'ref_kpi_pertanyaan_detail.ref_kpi_pertanyaan_id' )
                            ->where('ref_kpi_pertanyaan_detail.ref_kpi_pertanyaan_id', '=', $find->id);

      return $kpipertanyaanDetail->get();

    }


    public function editPertanyaan($indikator)
    {
        $kpiPertanyaanDetail = KpiPertanyaanDetail::findBySlug($indikator);
        // dd($kpiPertanyaanDetail);
        return $kpiPertanyaanDetail;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $kpipertanyaan)
    {
        $this->authorize('Manage Kpi Indikator');

        $kpipertanyaan = KpiPertanyaan::findBySlug($kpipertanyaan);
        $kpipertanyaan->fill(
          $request->only(
            'indikator',
            // 'active'
          )
        );

        $this->kpipertanyaan->save($kpipertanyaan, $request->input());
        return $this->redirectResponse($request, 'Pertanyaan berhasil diperbaharui.');
    }

    public function updatePertanyaan(Request $request, $indikator)
    {
      // dd($request->toArray(), $indikator);
        $this->authorize('Manage Kpi Indikator');

        $detail = KpiPertanyaanDetail::findBySlug($indikator);
        $detail->fill(
          $request->only(
            'kpi',
            'bobot_kpi',
          )
        );


        $this->kpipertanyaan->savePertanyaan($detail, $request->input());
        return $this->redirectResponse($request, 'Pertanyaan berhasil diperbaharui.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($kpipertanyaan, Request $request)
    {
        $this->authorize('Manage Kpi Indikator');
        $kpipertanyaan = KpiPertanyaan::findBySlug($kpipertanyaan);

        $this->kpipertanyaan->destroy($kpipertanyaan);

        return $this->redirectResponse($request, 'Pertanyaan berhasil dihapus!.');
    }

    public function destroyPertanyaan($indikator, Request $request)
    {
        $this->authorize('Manage Kpi Indikator');
        $detail = KpiPertanyaanDetail::findBySlug($indikator);

        $this->kpipertanyaan->destroyPertanyaan($detail);

        return $this->redirectResponse($request, 'Pertanyaan berhasil dihapus!.');
    }

    public function activeToggle($kpipertanyaan)
    {
      $this->authorize('Manage Kpi Indikator');
      $kpipertanyaan = KpiPertanyaan::findBySlug($kpipertanyaan);

      $kpipertanyaan->update(['active' => !$kpipertanyaan->active]);
    }

    public function up($kpipertanyaan, Request $request)
    {
      $this->authorize('Manage Kpi Indikator');
      $kpipertanyaan = KpiPertanyaan::findBySlug($kpipertanyaan);
      $kpipertanyaan->moveOrderUp();
      return $this->redirectResponse($request, 'Urutan naik');
    }

    public function down($kpipertanyaan, Request $request)
    {
      $this->authorize('Manage Kpi Indikator');
      $kpipertanyaan = KpiPertanyaan::findBySlug($kpipertanyaan);
      $kpipertanyaan->moveOrderDown();
      return $this->redirectResponse($request, 'Urutan turun');
    }

    public function start($kpipertanyaan, Request $request)
    {
      $this->authorize('Manage Kpi');
      $kpipertanyaan = KpiPertanyaan::findBySlug($kpipertanyaan);
      $kpipertanyaan->moveToStart();
      return $this->redirectResponse($request, 'Urutan naik');
    }

    public function end($kpipertanyaan, Request $request)
    {
      $this->authorize('Manage Kpi');
      $kpipertanyaan = KpiPertanyaan::findBySlug($kpipertanyaan);
      $kpipertanyaan->moveToEnd();
      return $this->redirectResponse($request, 'Urutan naik');
    }

    public function batchAction(Request $request)
    {
      $this->authorize('Manage Kpi');
      $action = $request->get('action');
      $ids = $request->get('ids');

      switch ($action) {
        case 'destroy':
          $this->kpipertanyaan->batchDestroy($ids);

          return $this->redirectResponse($request, 'KPI Indikator terpilih telah dihapus!');
          break;
        case 'activate':
          $this->kpipertanyaan->batchActivate($ids);

          return $this->redirectResponse($request, 'KPI Indikator terpilih telah diaktifkan.');
          break;
        case 'deactivate':
          $this->kpipertanyaan->batchDeactivate($ids);

          return $this->redirectResponse($request, 'KPI Indikator terpilih telah dinonaktifkan.');
          break;
      }

      return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
    }

    public function toArray()
    {
      $data = [
        'id' => $this->id,
        'indikator' => $this->indikator
      ];
    }
}
