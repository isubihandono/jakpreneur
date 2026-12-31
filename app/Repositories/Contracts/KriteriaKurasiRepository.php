<?php

namespace App\Repositories\Contracts;

use App\Models\KriteriaKurasi;
use Illuminate\Http\UploadedFile;

/**
 * Interface KriteriaKurasi.
 */
interface KriteriaKurasiRepository extends BaseRepository
{
  public function save(KriteriaKurasi $item, array $input, UploadedFile $image = null);

  public function destroy(KriteriaKurasi $item);
}
