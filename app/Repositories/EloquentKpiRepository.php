<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\KpiPenilaian;
use App\Models\KpiPenilaianDetail;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KpiRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EloquentKpiRepository extends EloquentBaseRepository implements KpiRepository
{


  public function __construct(KpiPenilaian $kpiPenilaian)
  {
    parent::__construct($kpiPenilaian);
  }

  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);
    return $query;
  }

  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = KpiPenilaianDetail::query()->whereIn('ref_kpi_penilaian_det_id',$ids);

      $kpiPenilaians = $query->get();

      foreach ($kpiPenilaians as $kpiPenialan) {
        $this->destroy($kpiPenilaians);
      }

      return true;
    });

    return true;
  }


  public function save(Request $request)
  {


    $kpi = KpiPenilaian::create([
      'pendamping_id' => $request->pendamping['id'],
      'input_by' => auth()->user()->id,
      'input' => Carbon::now()
    ]);

    if ($kpi) {
      # code...
      foreach ($request->pertanyaan as $key => $value) {
        # code...
        KpiPenilaianDetail::create([
          'kpi_id' => $kpi->id,
          'ref_kpi_pertanyaan_det_id' => $value['kpi_id'],
          'realisasi_perbulan' => $value['realisasi_perbulan'],
          'skor' => $value['realisasi_perbulan'] / $value['target_tahun']
        ]);
      }
    }
  }

  public function saveTarget(Request $request)
  {

    $kpi = KpiPenilaian::create([
      'pendamping_id' => $request->pendamping['id'],
    ]);

    $getTw = [
      'tw1' => [1, 2, 3],
      'tw2' => [4, 5, 6],
      'tw3' => [7, 8, 9],
      'tw4' => [10, 11, 12]
    ];


    foreach ($request->pertanyaan as $idx => $det) {
      foreach ($det as $key => $val) {
        if(str_contains($key, 'target_tw')) {
          $txt = explode('_', $key);
          foreach ($getTw[$txt[1]] as $ky => $value) {
            KpiPenilaianDetail::create([
              'target' => $val,
              'bulan' => $value,
              'kpi_id' => $kpi->id,
              'ref_kpi_pertanyaan_det_id' => $det['kpi_id'],
            ]);
          }
        }
      }

      // if ($kpi) {
      //   $target = [
      //     'tw1'  => [
      //       [
      //         'kpi_id' => $kpi->id,
      //         'ref_kpi_pertanyaan_det_id' => $det['kpi_id'],
      //         'target' => $det['target'],
      //       ],
      //       [
      //         'kpi_id' => $kpi->id,
      //         'ref_kpi_pertanyaan_det_id' => $det['kpi_id'],
      //         'target' => $det['target'],
      //       ]
      //       ],
      //       'tw2' => [
      //         'kpi_id' => $kpi->id,
      //         'ref_kpi_pertanyaan_det_id' => $det['kpi_id'],
      //         'target' => $det['target'],
      //       ],
      //     // 'tw3' => [
      //     //   'kpi_id' => $kpi->id,
      //     //   'ref_kpi_pertanyaan_det_id' => $value['kpi_id'],
      //     //   'target' => $value['target'],
      //     // ],
      //     // 'tw4' => [
      //     //   'kpi_id' => $kpi->id,
      //     //   'ref_kpi_pertanyaan_det_id' => $value['kpi_id'],
      //     //   'target' => $value['target'],
      //     // ],
      //   ];
      //   $getTw = [
      //     'tw1' => [1, 2, 3],
      //     'tw2' => [4, 5, 6],
      //     'tw3' => [7, 8, 9],
      //     'tw4' => [10, 11, 12]
      //   ];
      //   dd($getTw);
      //   foreach ($target as $tw => $value) {
      //     if (in_array($tw, $getTw)) {
      //       foreach ($getTw[$tw] as $key => $value) {
      //         KpiPenilaianDetail::create([
      //           'target' => $target['key  ']['value'],
      //           'bulan' => $value,
      //         ]);
      //       };
      //     }
      //   };

      // }



    }
  }

  public function update(Request $request)
  {

    foreach ($request->penilaian as $key => $value) {
      $find = KpiPenilaianDetail::where('kpi_id', $value['id'])
      ->where('id', $value['penilaian_id'])->first();

      if ($find) {
        # code...
        $find->update([
          'realisasi_perbulan' => $value['realisasi_perbulan'],
          'skor' => $value['realisasi_perbulan'] / $value['target_tahun']
        ]);
      }
    }
  }

  public function addRealisasi(Request $request)
  {
    $kpis = new Request($request->kpirealisasi);
    $kpis = $kpis->only(['tw1','tw2','tw3','tw4']);
    $kpi = KpiPenilaian::where('id', $request->kpirealisasi['kpi_id'])->first();
    if ($kpi) {
      $kpi->update([
        'is_approve' => 1
      ]);
    }
    foreach ($kpis as $key => $kpi) {
      $getTw = [
          'tw1' => [1, 2, 3],
          'tw2' => [4, 5, 6],
          'tw3' => [7, 8, 9],
          'tw4' => [10, 11, 12]
        ];

      $find = KpiPenilaianDetail::where('kpi_id', $request->kpirealisasi['kpi_id'])
      ->where('ref_kpi_pertanyaan_det_id', $request->kpirealisasi['ref_kpi_pertanyaan_id'])
      ->whereIn('bulan', $getTw[$key]);
      if ($find) {
        $find->update([
          'realisasi' => $kpi,
          'realisasi_active' => 1,
          'validasi' => 1
        ]);
      }
    }
  }

  // public function addValidasi($kpirealisasi, Request $request)
  // {

  //   $find = KpiPenilaian::findBySlug($kpirealisasi);
  //   $kpi = KpiPenilaian::where('id', $find['id'])->first();
  //   dd($kpi);
  //   // $kpi = KpiPenilaian::where('id', $request->kpirealisasi['kpi_id'])->first();
  //   $kpi->update([
  //     'is_approve' => 2,
  //     'approved_by' => auth()->user()->id
  //   ]);

  // }

  public function destroy(KpiPenilaian $kpiPenilaian)
  {
    if (!$kpiPenilaian->delete()) {
      throw new GeneralException('Error Delete Pertanyaan');
    }

    return true;
  }

}
