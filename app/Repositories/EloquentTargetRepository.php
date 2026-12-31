<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Target;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\TargetRepository;

/**
 * Class EloquentTargetRepository.
 */
class EloquentTargetRepository extends EloquentBaseRepository implements TargetRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param Target                                              $target
   */
  public function __construct(Target $target)
  {
    parent::__construct($target);
  }

  public function activate($id)
  {
    $target = $this->model->find($id);
    return $target ? $target->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $target = $this->model->find($id);
    return $target ? $target->update(['active', false]) : null;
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

  public function save(Target $target, array $input)
  {
    DB::transaction(function () use ($target, $input) {
      if (!$target->save()) {
        throw new GeneralException('target tidak bisa disimpan!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param Target $target
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Target $target)
  {
    if (!$target->delete()) {
      throw new GeneralException('Error Delete target');
    }

    return true;
  }

  public function cekData($skpd_id, $tahun)
  {
    $count = $this->query()
            ->where('skpd_id', $skpd_id)
            ->where('tahun', $tahun)
            ->count('id');
    return $count;
  }

  public function getData($skpd_id, $tahun)
  {
    $data = $this->query()
            ->where('skpd_id', $skpd_id)
            ->where('tahun', $tahun)
            ->get();
    return $data;
  }

}
