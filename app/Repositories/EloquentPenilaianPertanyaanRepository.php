<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PenilaianPertanyaan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PenilaianPertanyaanRepository;

/**
 * Class EloquentPenilaianPertanyaanRepository.
 */
class EloquentPenilaianPertanyaanRepository extends EloquentBaseRepository implements PenilaianPertanyaanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PenilaianPertanyaan                                              $pertanyaan
   */
  public function __construct(PenilaianPertanyaan $pertanyaan)
  {
    parent::__construct($pertanyaan);
  }

  public function activate($id)
  {
    $pertanyaan = $this->model->find($id);
    return $pertanyaan ? $pertanyaan->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $pertanyaan = $this->model->find($id);
    return $pertanyaan ? $pertanyaan->update(['active', false]) : null;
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

      $pertanyaans = $query->get();

      foreach ($pertanyaans as $p) {
        $this->destroy($p);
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

  /**
   * @param PenilaianPertanyaan  $pertanyaan
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\PenilaianPertanyaan
   */
  public function save(PenilaianPertanyaan $pertanyaan, array $input)
  {
    $saved = DB::transaction(function () use ($pertanyaan, $input) {
      if (!$pertanyaan->save()) {
        // throw new GeneralException('PenilaianPertanyaan tersebut tidak bisa disimpan!');
        return false;
      }

      return true;
    });

    return $saved;
  }

  /**
   * @param PenilaianPertanyaan $pertanyaan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PenilaianPertanyaan $pertanyaan)
  {
    if (!$pertanyaan->delete()) {
      throw new GeneralException('Error Delete Pertanyaan');
    }

    return true;
  }

}
