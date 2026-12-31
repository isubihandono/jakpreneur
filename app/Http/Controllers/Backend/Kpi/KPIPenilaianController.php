<?php

namespace App\Http\Controllers\Backend\Kpi;

use Carbon\Carbon;
use App\Models\KpiPenilaian;
use Illuminate\Http\Request;
use App\Models\ProfilPendamping;
use App\Models\KpiPenilaianDetail;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\KpiIndexResource;
use App\Http\Resources\KpiDetailResource;
use App\Repositories\Contracts\KpiRepository;
use App\Http\Resources\PendampingInfoResource;
use App\Http\Resources\PendampingIndexResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\KpiPenilaianDetailIndexResource;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class KPIPenilaianController extends BackendController
{

  protected $kpiPenilaian;

  public function __construct(KpiRepository $kpiPenilaian)
  {
    $this->kpiPenilaian = $kpiPenilaian;
  }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index(Request $request)
    {

      $skpd = null;
      try {
        $skpd = auth()->user()->profil->skpd;
      } catch (\Throwable $th) {
        //throw $th;
      }
      $kode_skpd = $skpd ? $skpd->kode : '';

     $query = KpiPenilaian::select([
       'kpi_penilaian.id',
       'kpi_penilaian.pendamping_id',
       'profil_pendamping.nama',
       'kpi_penilaian.is_approve',
       'kpi_penilaian.created_at'

     ])
     ->join('profil_pendamping', 'profil_pendamping.id', '=', 'kpi_penilaian.pendamping_id')
     ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id');

    if (!empty($kode_skpd)) {
      $kodeSkpd = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->where('ref_skpd.kode', $kode_skpd);
      }
    }
    if ($request->bulan) {
      $request->merge(['req_month' => $request->bulan]);
      $bulan = substr($request->bulan, 0, 2);
      $tahun = substr($request->bulan, 2, 4);
      $query = $query->whereMonth('kpi_penilaian.created_at', $bulan)
              ->wherein('ref_skpd.kode', $kodeSkpd)
              ->whereYear('kpi_penilaian.created_at', $tahun)
              ->orderBy('profil_pendamping.nama', 'ASC');
      }
        $requestSearchQuery = new RequestSearchQuery($request, $query, [
          'profil_pendamping.nama',
          'profil_pendamping.idphl',
          'profil_pendamping.email',
          'profil_pendamping.ponsel',
          'profil_pendamping.alamat',
          'profil_kasatpel.nama',
          'ref_skpd.nama',
          'kpi_penilaian.pendamping_id'
        ]);
        $result = $requestSearchQuery->result();

        return KpiIndexResource::collection($result);

    return $result;
    }

    public function pertanyaan($slug, Request $request)
    {
      $pendamping = ProfilPendamping::findBySlug($slug);
      // dd($pendamping->id);
      $subquery = DB::table('KPI_PENILAIAN_DETAIL')
      ->select([
        'KPI_PENILAIAN_DETAIL.REF_KPI_PERTANYAAN_DET_ID',
        'KPI_PENILAIAN.PENDAMPING_ID',
        'KPI_PENILAIAN_DETAIL.TARGET'
      ])
        ->leftJoin('KPI_PENILAIAN', 'KPI_PENILAIAN.ID', '=', 'KPI_PENILAIAN_DETAIL.KPI_ID')
        ->where('KPI_PENILAIAN.PENDAMPING_ID', $pendamping->id)
        ->whereRaw('TO_CHAR("KPI_PENILAIAN"."CREATED_AT", \'MMYYYY\') = TO_CHAR(SYSDATE, \'MMYYYY\')');
      // ->whereMonth('INPUT', $month)
      // ->whereYear('INPUT', $year);
      $pertanyaan = DB::table('REF_KPI_PERTANYAAN_DETAIL')
      ->select([
        'REF_KPI_PERTANYAAN_DETAIL.ID AS KPI_ID',
        'REF_KPI_PERTANYAAN.INDIKATOR',
        'REF_KPI_PERTANYAAN_DETAIL.KPI',
        'REF_KPI_PERTANYAAN_DETAIL.BOBOT_KPI',
        'subquery.TARGET',
        DB::raw('DECODE("SUBQUERY"."TARGET", NULL, 1, 0) AS TARGET_ACTIVE')
      ])
        ->join('REF_KPI_PERTANYAAN', 'REF_KPI_PERTANYAAN.ID', '=', 'REF_KPI_PERTANYAAN_DETAIL.REF_KPI_PERTANYAAN_ID')
        ->leftJoinSub($subquery, 'subquery', 'subquery.REF_KPI_PERTANYAAN_DET_ID', '=', 'REF_KPI_PERTANYAAN_DETAIL.ID')
        ->orderBy('REF_KPI_PERTANYAAN.ID');


      // dd($pertanyaan->toSql(), $pertanyaan->getBindings());
      return $pertanyaan->get();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
      $skpd = null;
      try {
        $skpd = auth()->user()->profil->skpd;
      } catch (\Throwable $th) {
        //throw $th;
      }
      $kode_skpd = $skpd ? $skpd->kode : '';

      $query = KpiPenilaian::select([
        'kpi_penilaian.id',
        'kpi_penilaian.is_approve',
        'kpi_penilaian.pendamping_id',
        'profil_pendamping.nama',
        'profil_pendamping.created_at'
      ])
      ->join('profil_pendamping', 'profil_pendamping.id', '=', 'kpi_penilaian.pendamping_id')
      ->where('kpi_penilaian.is_approve', 1);

      if ($request->bulan) {
        $request->merge(['req_month' => $request->bulan]);
        $bulan = substr($request->bulan, 0, 2);
        $tahun = substr($request->bulan, 2, 4);
        $query = $query->whereMonth('profil_pendamping.created_at', $bulan)
                        ->whereYear('profil_pendamping.created_at', $tahun)
                        ->orderBy('profil_pendamping.nama', 'ASC');
      }
      $data =
        $requestSearchQuery = new RequestSearchQuery($request, $query, [
          'kpi_penilaian.id',
          'kpi_penilaian.is_approve',
          'profil_pendamping.nama',
          'profil_pendamping.created_at'
        ]);
        $result = $requestSearchQuery->result();
        return KpiIndexResource::collection($result);
      return $data;
    }

    public function searchPendamping(Request $request)
    {
      $skpd = null;
      try {
        $skpd = auth()->user()->profil->skpd;
      } catch (\Throwable $th) {
        //throw $th;
      }
      $kode_skpd = $skpd ? $skpd->kode : '';

      $query = ProfilPendamping::select([
        'profil_pendamping.id'
        , 'profil_pendamping.nama'
        , 'profil_pendamping.created_at'
        , 'profil_pendamping.skpd_id'
      ])
      ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id');


      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $kode_skpd = str_replace('000', '%', $kode_skpd);
          $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
        }
      }
      if ($request->bulan) {
        $request->merge(['req_month' => $request->bulan]);
        $bulan = substr($request->bulan, 0, 2);
        $tahun = substr($request->bulan, 2, 4);
        $query = $query->whereMonth('profil_pendamping.created_at', $bulan)
          ->whereYear('profil_pendamping.created_at', $tahun)
          ->orderBy('profil_pendamping.nama', 'ASC');
      }

      $data =
        $requestSearchQuery = new RequestSearchQuery($request, $query, [
          'profil_pendamping.nama',
          'profil_pendamping.created_at'
        ]);
      $result = $requestSearchQuery->result();
      return PendampingInfoResource::collection($result);
      return $data;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      // dd($request);
      $this->authorize('Manage Kpi');

      $this->kpiPenilaian->save($request);

      return $this->redirectResponse($request, 'KPI Penilaian berhasil disimpan.');
    }

    public function storeTarget(Request $request)
    {
      // dd($request);
      $this->authorize('Manage Kpi Target');
      // dd($request);
      $this->kpiPenilaian->saveTarget($request);

      return $this->redirectResponse($request, 'KPI Penilaian berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showPertanyaan(Request $request)
    {
      // $year = Carbon::now()->format('Y');
      // $month = Carbon::now()->format('m');
      $pendamping = ProfilPendamping::findBySlug($request->pendamping);

      $subquery = DB::table('KPI_PENILAIAN_DETAIL')
        ->select([
          'KPI_PENILAIAN_DETAIL.REF_KPI_PERTANYAAN_DET_ID',
          'KPI_PENILAIAN.PENDAMPING_ID',
          'KPI_PENILAIAN_DETAIL.REALISASI_PERBULAN',
          'KPI_PENILAIAN.INPUT_BY'
        ])
        ->leftJoin('KPI_PENILAIAN', 'KPI_PENILAIAN.ID', '=', 'KPI_PENILAIAN_DETAIL.KPI_ID')
        ->where('KPI_PENILAIAN.PENDAMPING_ID', $pendamping->id)
        ->whereRaw('TO_CHAR(INPUT, \'YYYYMM\') = TO_CHAR(SYSDATE, \'YYYYMM\')');
        // ->whereMonth('INPUT', $month)
        // ->whereYear('INPUT', $year);

      $pertanyaan = DB::table('REF_KPI_PERTANYAAN_DETAIL')
          ->select([
            'REF_KPI_PERTANYAAN_DETAIL.ID AS KPI_ID',
            'REF_KPI_PERTANYAAN.INDIKATOR',
            'REF_KPI_PERTANYAAN_DETAIL.KPI',
            'REF_KPI_PERTANYAAN_DETAIL.BOBOT_KPI',
            'REF_KPI_PERTANYAAN_DETAIL.TARGET_TAHUN',
            'subquery.REALISASI_PERBULAN',
            DB::raw('DECODE("SUBQUERY"."REALISASI_PERBULAN", NULL, 1, 0) AS REALISASI_ACTIVE')
          ])
          ->join('REF_KPI_PERTANYAAN', 'REF_KPI_PERTANYAAN.ID', '=', 'REF_KPI_PERTANYAAN_DETAIL.REF_KPI_PERTANYAAN_ID')
          ->leftJoinSub($subquery, 'subquery', 'subquery.REF_KPI_PERTANYAAN_DET_ID', '=', 'REF_KPI_PERTANYAAN_DETAIL.ID')
          ->orderBy('REF_KPI_PERTANYAAN.ID');


      // dd($pertanyaan->toSql(), $pertanyaan->getBindings());
      return $pertanyaan->get();
    }

    public function getCalculateTw($penilaian)
    {
      $kpi = KpiPenilaian::findBySlug($penilaian);
      $kpiDetail = \DB::table('kpi_penilaian_detail')->select([
        DB::raw("DISTINCT kpi_penilaian_detail.ref_kpi_pertanyaan_det_id as pertanyaan_id"),
        DB::raw("SUM (kpi_penilaian_detail.target) AS total_target"),
        DB::raw("SUM (NVL(kpi_penilaian_detail.realisasi, 0) ) AS total_realisasi"),
        'ref_kpi_pertanyaan_detail.bobot_kpi'
      ])
      ->where('kpi_penilaian_detail.kpi_id', $kpi->id)
      ->leftJoin('kpi_penilaian', 'kpi_penilaian.id', '=', 'kpi_penilaian_detail.kpi_id')
      ->join('ref_kpi_pertanyaan_detail', 'ref_kpi_pertanyaan_detail.id', '=', 'kpi_penilaian_detail.ref_kpi_pertanyaan_det_id')
      ->join('profil_pendamping', 'profil_pendamping.id', '=', 'kpi_penilaian.pendamping_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id')
      ->groupBy(
        'kpi_penilaian_detail.ref_kpi_pertanyaan_det_id',
        'kpi_penilaian.id',
        'ref_kpi_pertanyaan_detail.bobot_kpi'
      )
      ->orderBy('kpi_penilaian_detail.ref_kpi_pertanyaan_det_id')
      ->get();

      // looping for get skor akhir
      foreach($kpiDetail as $key => $val){
        $kpiDetail[$key]->skor_akhir = $val->total_realisasi == 0 ? 0 : $val->total_target / $val->total_realisasi * $val->bobot_kpi;
      }

      return response()->json($kpiDetail);
    }

    public function showPenilaian($penilaian)
    {
      $getKpi = KpiPenilaian::findBySlug($penilaian);

      $kpiDetail = KpiPenilaianDetail::select([
        DB::raw("DISTINCT kpi_penilaian_detail.ref_kpi_pertanyaan_det_id as pertanyaan_id"),
        'kpi_penilaian.id',
        'kpi_penilaian_detail.kpi_id',
        'profil_pendamping.nama as pendamping',
        'profil_pendamping.idphl',
        'ref_skpd.nama as skpd',
        'ref_kpi_pertanyaan_detail.kpi',
        'ref_kpi_pertanyaan_detail.bobot_kpi',
        'kpi_penilaian_detail.validasi'
      ])
      ->where('kpi_penilaian_detail.kpi_id', $getKpi->id)
      ->leftJoin('kpi_penilaian', 'kpi_penilaian.id', '=', 'kpi_penilaian_detail.kpi_id')
      ->join('ref_kpi_pertanyaan_detail', 'ref_kpi_pertanyaan_detail.id', '=', 'kpi_penilaian_detail.ref_kpi_pertanyaan_det_id')
      ->join('profil_pendamping', 'profil_pendamping.id', '=', 'kpi_penilaian.pendamping_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id')
      ->orderBy('kpi_penilaian_detail.ref_kpi_pertanyaan_det_id')
      ->get();

      return KpiDetailResource::collection($kpiDetail);

    }

    public function showPenilaianDetail($penilaian)
    {
    $getSlug = KpiPenilaian::findBySlug($penilaian);
    // $id = $penilaian->id;

    $kpiDetail = KpiPenilaianDetail::select([
      'kpi_penilaian_detail.id',
      'ref_kpi_pertanyaan.indikator',
      'ref_kpi_pertanyaan_detail.kpi',
      'ref_kpi_pertanyaan_detail.bobot_kpi',
      'ref_kpi_pertanyaan_detail.target_tahun',
      'kpi_penilaian_detail.realisasi_perbulan',
      'kpi_penilaian_detail.skor',
      'users.name as input_by'
      ])
      ->leftJoin('kpi_penilaian', 'kpi_penilaian_detail.kpi_id', '=', 'kpi_penilaian.id')
      ->leftJoin('profil_pendamping', 'kpi_penilaian.input_by', '=', 'profil_pendamping.id')
      ->join('ref_kpi_pertanyaan_detail', 'kpi_penilaian_detail.ref_kpi_pertanyaan_det_id', 'ref_kpi_pertanyaan_detail.id')
      ->join('ref_kpi_pertanyaan', 'ref_kpi_pertanyaan_detail.ref_kpi_pertanyaan_id', 'ref_kpi_pertanyaan.id')
      ->join('users', 'kpi_penilaian.input_by', '=', 'users.id')

      ->where('kpi_id', $getSlug->id)
      ->orderBy('ref_kpi_pertanyaan.id')->get();
      // dd($kpiDetail);
      return $kpiDetail;

    }
  /**$getSlug = KpiPenilaian::findBySlug($penilaian);
   * Show the form for editing the speciApp\Models\KpiPenilianfied resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
    public function editPenilaianPendamping($penilaian)
    {
    $getSlug = KpiPenilaian::findBySlug($penilaian);
    $penilaianPendamping = KpiPenilaianDetail::select([
      'kpi_penilaian.id',
      'kpi_penilaian_detail.id AS penilaian_id',
      'profil_pendamping.nama',
      'ref_kpi_pertanyaan.indikator',
      'ref_kpi_pertanyaan_detail.kpi',
      'ref_kpi_pertanyaan_detail.bobot_kpi',
      'ref_kpi_pertanyaan_detail.target_tahun',
      'kpi_penilaian_detail.realisasi_perbulan',
    ])
    ->leftJoin('kpi_penilaian', 'kpi_penilaian_detail.kpi_id', '=', 'kpi_penilaian.id')
    ->leftJoin('profil_pendamping', 'kpi_penilaian.pendamping_id', '=', 'profil_pendamping.id')
    ->join('ref_kpi_pertanyaan_detail', 'kpi_penilaian_detail.ref_kpi_pertanyaan_det_id', 'ref_kpi_pertanyaan_detail.id')
    ->join('ref_kpi_pertanyaan', 'ref_kpi_pertanyaan_detail.ref_kpi_pertanyaan_id', 'ref_kpi_pertanyaan.id')

    ->where('kpi_penilaian.id', $getSlug->id)->get();
    // dd($penilaianPendamping);
    return $penilaianPendamping;

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updatePenilaianPendamping(Request $request)
    {
        $this->authorize('Manage Kpi');


        $this->kpiPenilaian->update($request);
        return $this->redirectResponse($request, 'Penilaian berhasil diperbaharui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($kpipenilaian, Request $request)
    {
      $this->authorize('Manage Kpi');
      $kpiPenilaian = KpiPenilaian::findBySlug($kpipenilaian);
        // $getID = $penilaian->id;
      // dd($kpiPenilaian);

        $this->kpiPenilaian->destroy($kpiPenilaian);
        return $this->redirectResponse($request, 'Penilaian telah dihapus!');
    }

    public function getRealisasi(Request $request)
    {
      $this->authorize('Manage Kpi Realisasi');

      $pendamping = null;

      try {
        $pendamping = auth()->user()->profil;
      } catch (\Throwable $th) {
        //throw $th;
      }
      $id_pendamping = $pendamping ? $pendamping->id : '';

      $query = KpiPenilaian::select([
        'kpi_penilaian.id',
        'kpi_penilaian.pendamping_id',
        'kpi_penilaian.is_approve',
        'profil_pendamping.nama',
        'kpi_penilaian.created_at'
      ])
      ->join('profil_pendamping', 'profil_pendamping.id', '=', 'kpi_penilaian.pendamping_id')
      ->groupBy(
        'kpi_penilaian.id',
        'kpi_penilaian.pendamping_id',
        'profil_pendamping.nama',
        'kpi_penilaian.is_approve',
        'kpi_penilaian.created_at'
      )
      ->where('kpi_penilaian.pendamping_id', $id_pendamping);
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'kpi_penilian.id',
        'kpi_penilaian.pendamping_id',
        'profil_pendamping.nama'
      ]);

      $result = $requestSearchQuery->result();

      return KpiIndexResource::collection($result);
      return $result;
    }

    public function getPendamping($kpi_id)
    {
      $this->authorize('Manage Kpi Realisasi');

      $kpi = KpiPenilaian::findBySlug($kpi_id);
      $table = \DB::connection(config('database.replica'))->table('profil_pendamping');
      $pendamping = $table->select([
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'ref_skpd.nama AS skpd'
      ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id')
      ->where('profil_pendamping.id', $kpi->pendamping_id)->first();

      return collect($pendamping);
    }

    public function realisasiDetail($kpirealisasi, Request $request)
    {

      $this->authorize('Manage Kpi Realisasi');

      $kpi = KpiPenilaian::findBySlug($kpirealisasi);

      $kpiDetail = KpiPenilaianDetail::
      select([
        DB::raw("DISTINCT kpi_penilaian_detail.ref_kpi_pertanyaan_det_id as pertanyaan_id"),
        'kpi_penilaian.id',
        'kpi_penilaian_detail.kpi_id',
        'profil_pendamping.nama as pendamping',
        'profil_pendamping.idphl',
        'ref_skpd.nama as skpd',
        'ref_kpi_pertanyaan_detail.kpi',
        'ref_kpi_pertanyaan_detail.bobot_kpi',
        'kpi_penilaian_detail.validasi'
      ])
      ->where('kpi_penilaian_detail.kpi_id', $kpi->id)
      ->leftJoin('kpi_penilaian', 'kpi_penilaian.id', '=', 'kpi_penilaian_detail.kpi_id')
      ->join('ref_kpi_pertanyaan_detail', 'ref_kpi_pertanyaan_detail.id', '=', 'kpi_penilaian_detail.ref_kpi_pertanyaan_det_id')
      ->join('profil_pendamping', 'profil_pendamping.id', '=', 'kpi_penilaian.pendamping_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id')
      ->orderBy('kpi_penilaian_detail.ref_kpi_pertanyaan_det_id')
      ->get();


      return KpiDetailResource::collection($kpiDetail);


    }


  public function addRealisasi(Request $request)
  {


    $this->authorize('Manage Kpi Realisasi');

    $this->kpiPenilaian->addRealisasi($request);
    return $this->redirectResponse($request, 'Realisasi berhasil di tambahkan.');
  }

  public function addValidasi($kpirealisasi, Request $request)
  {
    $this->authorize('Manage Kpi Realisasi');

    // dd(auth()->user());
    $find = KpiPenilaian::findBySlug($kpirealisasi);
    $kpi = KpiPenilaian::where('id', $find->id)->update([
      'is_approve' => 2,
      'approve_by' => auth()
    ]);
    // $kpi->update([
    //   'is_approve' => 2,
    //   'approve_by' => auth()->user()->id
    // ]);

    // $this->kpiPenilaian->addValidasi($kpirealisasi);
    return $this->redirectResponse($kpi, 'Validasi berhasil.');
  }

}
