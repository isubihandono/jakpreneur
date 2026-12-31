<?php

namespace App\Repositories\Contracts;

use App\Models\VideoPemasaran;
use Illuminate\Http\UploadedFile;

/**
 * Interface VideoPemasarantory.
 */
interface VideoPemasaranRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(VideoPemasaran $slide, array $input, UploadedFile $image = null);

  public function destroy(VideoPemasaran $slide);
}
