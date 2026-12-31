<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\JenisDokumen;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\JenisDokumenRepository;
use App\Models\KelompokSasaranAktifitas;

/**
 * Class EloquentJenisDokumenRepository.
 */
class EloquentJenisDokumenRepository extends EloquentBaseRepository implements JenisDokumenRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param JenisDokumen                                              $jenis_dok
   */
  public function __construct(JenisDokumen $jenis_dok)
  {
    parent::__construct($jenis_dok);
  }

  public function activate($id)
  {
    $jenis_dok = $this->model->find($id);
    return $jenis_dok ? $jenis_dok->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $jenis_dok = $this->model->find($id);
    return $jenis_dok ? $jenis_dok->update(['active', false]) : null;
  }

  /**
   * @param array $ids
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);
    return $query;
  }

  /**
   * @param array $ids
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      /** @var JenisDokumen[] $jenis_doks */
      $jenis_doks = $query->get();

      foreach ($jenis_doks as $jenis_dok) {
        $this->destroy($jenis_dok);
      }

      return true;
    });

    return true;
  }

  /**
   * @param array $ids
   *
   * @throws \Throwable
   * @throws \Exception
   *
   * @return mixed
   */
  public function batchActivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $rows = $query->get();

      foreach ($rows as $row) {
        $row->update(['active' => true]);
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $rows = $query->get();

      foreach ($rows as $row) {
        $row->update(['active' => false]);
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(JenisDokumen $jenis_dok, array $input)
  {
    DB::transaction(function () use ($jenis_dok, $input) {
      if (!$jenis_dok->save()) {
        throw new GeneralException('Jenis Dokumen tersebut tidak bisa disimpan!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param JenisDokumen $jenis_dok
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(JenisDokumen $jenis_dok)
  {
    if (!$jenis_dok->delete()) {
      throw new GeneralException('Error Delete Jenis Dokumen');
    }

    return true;
  }

}
