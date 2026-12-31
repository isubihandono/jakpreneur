<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Skpd;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\SkpdRepository;

/**
 * Class EloquentSkpdRepository.
 */
class EloquentSkpdRepository extends EloquentBaseRepository implements SkpdRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param Skpd                                              $skpd
   */
  public function __construct(Skpd $skpd)
  {
    parent::__construct($skpd);
  }

  public function activate($id)
  {
    $skpd = $this->model->find($id);
    return $skpd ? $skpd->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $skpd = $this->model->find($id);
    return $skpd ? $skpd->update(['active', false]) : null;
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

      /** @var Skpd[] $skpds */
      $skpds = $query->get();

      foreach ($skpds as $skpd) {
        $this->destroy($skpd);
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

      if (Gate::check('Manage Referensi')) {
        if ($query->update(['active' => true])) {
          return true;
        }
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if (Gate::check('Manage Referensi')) {
        if ($query->update(['active' => false])) {
          return true;
        }
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(Skpd $skpd, array $input)
  {
    DB::transaction(function () use ($skpd, $input) {
      if (!$skpd->save()) {
        throw new GeneralException('Skpd tersebut tidak bisa disimpan!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param Skpd $skpd
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Skpd $skpd)
  {
    if (!$skpd->delete()) {
      throw new GeneralException('Error Delete Skpd');
    }

    return true;
  }

}
