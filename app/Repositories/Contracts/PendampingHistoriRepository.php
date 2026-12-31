<?php

namespace App\Repositories\Contracts;

use App\Models\PendampingHistori;

/**
 * Interface PendampingHistoriRepository.
 */
interface PendampingHistoriRepository extends BaseRepository
{
  public function save(PendampingHistori $record, array $input);

  public function destroy(PendampingHistori $record);
}
