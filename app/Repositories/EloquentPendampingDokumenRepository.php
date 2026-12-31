<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PendampingDokumen;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PendampingDokumenRepository;

/**
 * Class EloquentPendampingDokumenRepository.
 */
class EloquentPendampingDokumenRepository extends EloquentBaseRepository implements PendampingDokumenRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PendampingDokumen                                              $record
   */
  public function __construct(PendampingDokumen $record)
  {
    parent::__construct($record);
  }

  public function activate($id)
  {
    $record = $this->model->find($id);
    return $record ? $record->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $record = $this->model->find($id);
    return $record ? $record->update(['active', false]) : null;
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
      try {
        $query = $this->batchQuery($ids);

        /** @var PendampingDokumen[] $records */
        $records = $query->get();

        foreach ($records as $record) {
          $this->destroy($record);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Delete Error! ' . $ex->getMessage());
      }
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

  public function save(PendampingDokumen $record, array $input, UploadedFile $file = null)
  {
    DB::transaction(function () use ($record, $input, $file) {
      if (!$record->save()) {
        throw new GeneralException('Simpan Dokumen Pendamping GAGAL!');
      }

            // Dokumen Pendamping image
      /** @var Media $currentDok */
      $currentDok = $record->getMedia('dokumen pendamping')->first();

            // Delete current file if replaced or delete asking
      if ($currentDok && $file) {
        $currentDok->delete();
      }

      if ($file) {
        $record->addMedia($file)
          ->toMediaCollection('dokumen pendamping');
      }

      return true;
    });

    return true;
  }

  /**
   * @param PendampingDokumen $record
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PendampingDokumen $record)
  {
    if (!$record->delete()) {
      throw new GeneralException('Error Delete Dokumen Pendamping');
    }

    return true;
  }

}
