<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\JenisPelatihan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\JenisPelatihanRepository;

/**
 * Class EloquentJenisPelatihanRepository.
 */
class EloquentJenisPelatihanRepository extends EloquentBaseRepository implements JenisPelatihanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param JenisPelatihan                                              $jenis_pelatihan
   */
  public function __construct(JenisPelatihan $jenis_pelatihan)
  {
    parent::__construct($jenis_pelatihan);
  }

  public function activate($id)
  {
    $jenis_pelatihan = $this->model->find($id);
    return $jenis_pelatihan ? $jenis_pelatihan->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $jenis_pelatihan = $this->model->find($id);
    return $jenis_pelatihan ? $jenis_pelatihan->update(['active', false]) : null;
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

      $jenis_pelatihans = $query->get();

      foreach ($jenis_pelatihans as $jenis_pelatihan) {
        $this->destroy($jenis_pelatihan);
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

  /**
   * @param JenisPelatihan  $jenis_pelatihan
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\JenisPelatihan
   */
  public function save(JenisPelatihan $jenis_pelatihan, array $input)
  {
    DB::transaction(function () use ($jenis_pelatihan, $input) {
      if (!$jenis_pelatihan->save()) {
        throw new GeneralException('Jenis Pelatihan tersebut tidak bisa disimpan!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param JenisPelatihan $jenis_pelatihan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(JenisPelatihan $jenis_pelatihan)
  {
    if (!$jenis_pelatihan->delete()) {
      throw new GeneralException('Error Delete Jenis Pelatihan');
    }

    return true;
  }

}
