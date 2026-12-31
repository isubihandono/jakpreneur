<?php

namespace App\Repositories\Contracts;

use App\Models\Kabupaten;

/**
 * Interface KabupatenRepository.
 */
interface KabupatenRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(Kabupaten $data, array $input);

  public function destroy(Kabupaten $data);
}
