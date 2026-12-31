<?php

namespace App\Repositories\Contracts;

use App\Models\Pekerjaan;

/**
 * Interface PekerjaanRepository.
 */
interface PekerjaanRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(Pekerjaan $data, array $input);

  public function destroy(Pekerjaan $data);
}
