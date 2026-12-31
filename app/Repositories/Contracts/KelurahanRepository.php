<?php

namespace App\Repositories\Contracts;

use App\Models\Kelurahan;

/**
 * Interface KelurahanRepository.
 */
interface KelurahanRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(Kelurahan $data, array $input);

  public function destroy(Kelurahan $data);
}
