<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\AktifitasTahapan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\AktifitasTahapanRepository;
use App\Models\KelompokSasaranAktifitas;

/**
 * Class EloquentAktifitasTahapanRepository.
 */
class EloquentAktifitasTahapanRepository extends EloquentBaseRepository implements AktifitasTahapanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param AktifitasTahapan                                              $aktifitas_tahapan
   */
  public function __construct(AktifitasTahapan $aktifitas_tahapan)
  {
    parent::__construct($aktifitas_tahapan);
  }

  public function activate($id)
  {
    $aktifitas_tahapan = $this->model->find($id);
    return $aktifitas_tahapan ? $aktifitas_tahapan->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $aktifitas_tahapan = $this->model->find($id);
    return $aktifitas_tahapan ? $aktifitas_tahapan->update(['active', false]) : null;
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

      /** @var AktifitasTahapan[] $aktifitas_tahapans */
      $aktifitas_tahapans = $query->get();

      foreach ($aktifitas_tahapans as $aktifitas_tahapan) {
        $this->destroy($aktifitas_tahapan);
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
      try {
        $query = $this->batchQuery($ids);

        $rows = $query->get();

        foreach ($rows as $row) {
          $row->update(['active' => true]);
        }
        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Activate Error! ' . $ex->getMessage());
      }
    });

    return true;
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      try {
        $query = $this->batchQuery($ids);

        $rows = $query->get();

        foreach ($rows as $row) {
          $row->update(['active' => false]);
        }
        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Deactivate Error! ' . $ex->getMessage());
      }
    });

    return true;
  }

  public function save(AktifitasTahapan $aktifitas_tahapan, array $input)
  {
    DB::transaction(function () use ($aktifitas_tahapan, $input) {
      if (!$aktifitas_tahapan->save()) {
        throw new GeneralException('Aktifitas Tahapan tersebut tidak bisa disimpan!');
      }

      if (isset($input['kelompok'])) {
        //remove prev data
        KelompokSasaranAktifitas::where('aktifitas_id',$aktifitas_tahapan->id)->delete();
        //save new data
        foreach ($input['kelompok'] as $kid) {
          KelompokSasaranAktifitas::firstOrCreate([
            'tahapan_id'=>$input['tahapan_id'],
            'kelompok_sasaran_id'=>$kid,
            'aktifitas_id'=>$aktifitas_tahapan->id,
            'urutan' => $input['urutan']
          ]);
        }
      }
      return true;
    });

    return true;
  }

  /**
   * @param AktifitasTahapan $aktifitas_tahapan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(AktifitasTahapan $aktifitas_tahapan)
  {
    if (!$aktifitas_tahapan->delete()) {
      throw new GeneralException('Error Delete Aktifitas Tahapan');
    }

    return true;
  }

}
