<?php

namespace App\Repositories\Contracts;

use App\Models\RekrutmenSeleksi;
use Illuminate\Http\UploadedFile;

/**
 * Interface RekrutmenSeleksiRepository.
 */
interface RekrutmenSeleksiRepository extends BaseRepository
{
  public function publish($id);

  public function unpublish($id);

  public function save(RekrutmenSeleksi $record, array $input, UploadedFile $file = null);

  public function mendaftar(RekrutmenSeleksi $record, $pendaftar);

  public function destroy(RekrutmenSeleksi $record);
}
