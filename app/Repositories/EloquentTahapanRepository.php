<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Tahapan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\TahapanRepository;

/**
 * Class EloquentTahapanRepository.
 */
class EloquentTahapanRepository extends EloquentBaseRepository implements TahapanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param Tahapan                                              $tahapan
   */
  public function __construct(Tahapan $tahapan)
  {
    parent::__construct($tahapan);
  }

  public function activate($id)
  {
    $tahapan = $this->model->find($id);
    return $tahapan ? $tahapan->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $tahapan = $this->model->find($id);
    return $tahapan ? $tahapan->update(['active', false]) : null;
  }

  public function nextUrutan()
  {
    $current = $this->query()->max('urutan');
    return $current + 1;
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

      $rows = $query->get();

      foreach ($rows as $row) {
        $this->destroy($row);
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

  public function save(Tahapan $tahapan, array $input)
  {
    DB::transaction(function () use ($tahapan, $input) {
      if (!$tahapan->save()) {
        throw new GeneralException('Tahapan tersebut tidak bisa disimpan!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param Tahapan $tahapan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Tahapan $tahapan)
  {
    if (!$tahapan->delete()) {
      throw new GeneralException('Error Delete Tahapan');
    }

    return true;
  }

}
