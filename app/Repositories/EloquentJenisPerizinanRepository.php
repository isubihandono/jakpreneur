<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\JenisPerizinan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\JenisPerizinanRepository;
use App\Models\KelompokSasaranAktifitas;

/**
 * Class EloquentJenisPerizinanRepository.
 */
class EloquentJenisPerizinanRepository extends EloquentBaseRepository implements JenisPerizinanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param JenisPerizinan                                              $jenis_izin
   */
  public function __construct(JenisPerizinan $jenis_izin)
  {
    parent::__construct($jenis_izin);
  }

  public function activate($id)
  {
    $jenis_izin = $this->model->find($id);
    return $jenis_izin ? $jenis_izin->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $jenis_izin = $this->model->find($id);
    return $jenis_izin ? $jenis_izin->update(['active', false]) : null;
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

      /** @var JenisPerizinan[] $jenis_izins */
      $jenis_izins = $query->get();

      foreach ($jenis_izins as $jenis_izin) {
        $this->destroy($jenis_izin);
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

      $jenis_izins = $query->get();

      foreach ($jenis_izins as $jenis_izin) {
        $jenis_izin->update(['active' => true]);
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $jenis_izins = $query->get();

      foreach ($jenis_izins as $jenis_izin) {
        $jenis_izin->update(['active' => false]);
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(JenisPerizinan $jenis_izin, array $input)
  {
    DB::transaction(function () use ($jenis_izin, $input) {
      if (!$jenis_izin->save()) {
        throw new GeneralException('Jenis Perizinan tersebut tidak bisa disimpan!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param JenisPerizinan $jenis_izin
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(JenisPerizinan $jenis_izin)
  {
    if (!$jenis_izin->delete()) {
      throw new GeneralException('Error Delete Jenis Perizinan');
    }

    return true;
  }

}
