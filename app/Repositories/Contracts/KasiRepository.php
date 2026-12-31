<?php

namespace App\Repositories\Contracts;

use App\Models\RefTtdWuib;
use Illuminate\Http\UploadedFile;

/**
 * Interface Elearningtory.
 */
interface KasiRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(RefTtdWuib $slide, array $input, UploadedFile $image = null);

  public function destroy(RefTtdWuib $slide);
}
