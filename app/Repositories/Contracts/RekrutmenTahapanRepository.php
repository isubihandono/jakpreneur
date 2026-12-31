<?php

namespace App\Repositories\Contracts;

use App\Models\RekrutmenTahapan;
use Illuminate\Http\UploadedFile;

/**
 * Interface RekrutmenTahapanRepository.
 */
interface RekrutmenTahapanRepository extends BaseRepository
{
  public function save(RekrutmenTahapan $record, array $input, UploadedFile $file = null);

  public function destroy(RekrutmenTahapan $record);
}
