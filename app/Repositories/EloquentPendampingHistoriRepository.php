<?php

namespace App\Repositories;

use DB;
use App\Models\PendampingHistori;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PendampingHistoriRepository;

/**
 * Class EloquentPendampingHistoriRepository.
 */
class EloquentPendampingHistoriRepository extends EloquentBaseRepository implements PendampingHistoriRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PendampingHistori $record
   */
  public function __construct(PendampingHistori $record)
  {
    parent::__construct($record);
  }

  public function save(PendampingHistori $record, array $input)
  {
    DB::transaction(function () use ($record, $input) {
      if (!$record->save()) {
        throw new GeneralException('Simpan Histori Pendamping GAGAL!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param PendampingHistori $record
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PendampingHistori $record)
  {
    if (!$record->delete()) {
      throw new GeneralException('Error Delete Histori Pendamping');
    }

    return true;
  }

}
