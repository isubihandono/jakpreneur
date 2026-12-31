<?php

namespace App\Repositories\Contracts;

use App\Models\Elearning;
use Illuminate\Http\UploadedFile;

/**
 * Interface Elearningtory.
 */
interface ElearningRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(Elearning $slide, array $input, UploadedFile $image = null);

  public function destroy(Elearning $slide);
}
