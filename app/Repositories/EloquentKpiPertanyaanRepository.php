<?php

namespace App\Repositories;

use DB, Gate;
use App\Exceptions\GeneralException;
use App\Models\KpiPertanyaanDetail;
use App\Models\KpiPertanyaan;
use App\Repositories\Contracts\KpiPertanyaanRepository;

class EloquentKpiPertanyaanRepository extends EloquentBaseRepository implements KpiPertanyaanRepository
{


  public function __construct(KpiPertanyaan $kpipertanyaan)
  {
    parent::__construct($kpipertanyaan);
  }

  public function activate( $id)
  {
    $kpipertanyaan = $this->model->find($id);
    return $kpipertanyaan ? $kpipertanyaan->update(['active', true]) : null;

  }

  public function deactivate( $id)
  {
    $kpipertanyaan = $this->model->find($id);
    return $kpipertanyaan ? $kpipertanyaan->update(['active', false]) : null;

  }

  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);
    return $query;
  }

  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $kpipertanyaans = $query->get();

      foreach ($kpipertanyaans as $p) {
        $this->destroy($p);
      }

      return true;
    });

    return true;
  }

  public function batchActivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if ($query->update(['active' => true])) {
        return true;
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if ($query->update(['active' => false])) {
        return true;
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(KpiPertanyaan $kpipertanyaan, array $input)
  {
    $saved = DB::transaction(function () use ($kpipertanyaan, $input) {
      if (!$kpipertanyaan->save()) {
        // throw new GeneralException('PenilaianPertanyaan tersebut tidak bisa disimpan!');
        return false;
      }

      return true;
    });

    return $saved;
  }

  public function savePertanyaan(KpiPertanyaanDetail $kpipertanyaandetail, array $input)
  {
    $saved = DB::transaction(function () use ($kpipertanyaandetail, $input) {
      if (!$kpipertanyaandetail->save()) {
        // throw new GeneralException('PenilaianPertanyaan tersebut tidak bisa disimpan!');
        return false;
      }

      return true;
    });

    return $saved;
  }

  public function destroy(KpiPertanyaan $kpipertanyaan)
  {
    if (!$kpipertanyaan->delete()) {
      throw new GeneralException('Error Delete Pertanyaan');
    }

    return true;
  }

  public function destroyPertanyaan(KpiPertanyaanDetail $kpipertanyaandetail)
  {
    if (!$kpipertanyaandetail->delete()) {
      throw new GeneralException('Error Delete Pertanyaan');
    }

    return true;
  }
}
