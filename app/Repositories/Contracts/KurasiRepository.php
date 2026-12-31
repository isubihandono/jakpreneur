<?php

namespace App\Repositories\Contracts;

use App\Models\Kurasi;
use Illuminate\Http\UploadedFile;

/**
 * Interface TagRepository.
 */
interface KurasiRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function save(Kurasi $kurasi, array $input, UploadedFile $image_banner = null);

  public function update(Kurasi $kurasi, array $input, UploadedFile $image_banner = null);

  public function destroy(Kurasi $kurasi);
}
