<?php

namespace App\Repositories\Contracts;

use App\Models\Kecamatan;

/**
 * Interface KecamatanRepository.
 */
interface KecamatanRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(Kecamatan $data, array $input);

  public function destroy(Kecamatan $data);
}
