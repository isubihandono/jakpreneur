<?php

namespace App\Repositories\Contracts;

use App\Models\Berita;
use Illuminate\Http\UploadedFile;

/**
 * Interface BeritaRepository.
 */
interface BeritaRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function save(Berita $berita, array $input, UploadedFile $image = null);

  public function destroy(Berita $berita);
}
