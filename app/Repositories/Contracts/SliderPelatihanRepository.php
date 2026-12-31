<?php

namespace App\Repositories\Contracts;

use App\Models\SliderPelatihan;
use Illuminate\Http\UploadedFile;

/**
 * Interface SliderPelatihantory.
 */
interface SliderPelatihanRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(SliderPelatihan $slide, array $input, UploadedFile $image = null);

  public function destroy(SliderPelatihan $slide);
}
