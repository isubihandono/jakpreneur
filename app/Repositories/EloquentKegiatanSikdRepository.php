<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\KegiatanSikd;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KegiatanSikdRepository;

/**
 * Class EloquentKegiatanSikdRepository.
 */
class EloquentKegiatanSikdRepository extends EloquentBaseRepository implements KegiatanSikdRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param KegiatanSikd                                              $kegiatan_sikd
   */
  public function __construct(KegiatanSikd $kegiatan_sikd)
  {
    parent::__construct($kegiatan_sikd);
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

      $kegiatan_sikds = $query->get();

      foreach ($kegiatan_sikds as $kegiatan_sikd) {
        $this->destroy($kegiatan_sikd);
      }

      return true;
    });

    return true;
  }

  /**
   * @param KegiatanSikd  $kegiatan_sikd
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\KegiatanSikd
   */
  public function save(KegiatanSikd $kegiatan_sikd, array $input)
  {
    DB::transaction(function () use ($kegiatan_sikd, $input) {
      if (!$kegiatan_sikd->save()) {
        throw new GeneralException('Kegiatan Sikd tersebut tidak bisa disimpan!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param KegiatanSikd $kegiatan_sikd
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(KegiatanSikd $kegiatan_sikd)
  {
    if (!$kegiatan_sikd->delete()) {
      throw new GeneralException('Error Delete Kegiatan Sikd');
    }

    return true;
  }

}
