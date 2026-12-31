<?php

namespace App\Repositories\Contracts;

use App\Models\SliderKisah;
use Illuminate\Http\UploadedFile;

/**
 * Interface SliderKisahtory.
 */
interface SliderKisahRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(SliderKisah $slide, array $input, UploadedFile $image = null);

  public function destroy(SliderKisah $slide);
}
