<?php

namespace App\Repositories\Contracts;

use App\Models\Provinsi;

/**
 * Interface ProvinsiRepository.
 */
interface ProvinsiRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(Provinsi $data, array $input);

  public function destroy(Provinsi $data);
}
