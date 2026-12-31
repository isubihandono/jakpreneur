<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Kabupaten;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KabupatenRepository;

/**
 * Class EloquentKabupatenRepository.
 */
class EloquentKabupatenRepository extends EloquentBaseRepository implements KabupatenRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param Kabupaten                                              $item
   */
  public function __construct(Kabupaten $item)
  {
    parent::__construct($item);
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

      $items = $query->get();

      foreach ($items as $item) {
        $this->destroy($item);
      }

      return true;
    });

    return true;
  }

  /**
   * @param Kabupaten  $item
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\Kabupaten
   */
  public function save(Kabupaten $item, array $input)
  {
    DB::transaction(function () use ($item, $input) {
      if (!$item->save()) {
        throw new GeneralException('Data tersebut tidak bisa disimpan!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param Kabupaten $item
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Kabupaten $item)
  {
    if (!$item->delete()) {
      throw new GeneralException('Error Delete Data');
    }

    return true;
  }

}
