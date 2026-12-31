<?php

namespace App\Repositories;

use DB;
use App\Models\KelompokSasaran;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KelompokSasaranRepository;

/**
 * Class EloquentKelompokSasaranRepository.
 */
class EloquentKelompokSasaranRepository extends EloquentBaseRepository implements KelompokSasaranRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param KelompokSasaran                                              $kelompok_sasaran
   */
  public function __construct(KelompokSasaran $kelompok_sasaran)
  {
    parent::__construct($kelompok_sasaran);
  }

  public function activate($id)
  {
    $kelompok_sasaran = $this->model->find($id);
    return $kelompok_sasaran ? $kelompok_sasaran->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $kelompok_sasaran = $this->model->find($id);
    return $kelompok_sasaran ? $kelompok_sasaran->update(['active', false]) : null;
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

      $kelompok_sasarans = $query->get();

      foreach ($kelompok_sasarans as $kelompok_sasaran) {
        $this->destroy($kelompok_sasaran);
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

  /**
   * @param \App\Models\KelompokSasaran $kelompok_sasaran
   * @param array            $input
   *
   * @throws \App\Exceptions\GeneralException
   *
   * @return bool
   */
  public function save(KelompokSasaran $kelompok_sasaran, array $input)
  {
    DB::transaction(function () use ($kelompok_sasaran, $input) {
      if (!$kelompok_sasaran->save()) {
        // throw new GeneralException('Data Kelompok Sasaran tidak bisa disimpan');
        return false;
      }

      if (isset($input['tahapan'])) {
        //check first if thereis removed or added
        $current = $kelompok_sasaran->tahapans->pluck('id');
        $remove = $current->filter(function($item) use ($input) {
          return !in_array($item,$input['tahapan']);
        });
        $new = collect($input['tahapan']);
        $tahapans = $current->toArray();
        $added = $new->filter(function($item) use ($tahapans) {
          return !in_array($item,$tahapans);
        });
        if ($remove->count() > 0)
        {
          $kelompok_sasaran->tahapans()->detach($remove->toArray());
        }
        if ($added->count() > 0)
        {
          $kelompok_sasaran->tahapans()->attach($added->toArray());
        }

        return true;
      }

      //maybe it was delete all tahapan
      $current = $kelompok_sasaran->tahapans->pluck('id');
      $kelompok_sasaran->tahapans()->detach($current->toArray());

      return true;
    });

    return true;
  }

  /**
   * @param KelompokSasaran $kelompok_sasaran
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(KelompokSasaran $kelompok_sasaran)
  {
    if (!$kelompok_sasaran->delete()) {
      throw new GeneralException('Error Delete Kelompok Sasaran');
    }

    return true;
  }

}
