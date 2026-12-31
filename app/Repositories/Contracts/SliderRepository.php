<?php

namespace App\Repositories\Contracts;

use App\Models\Slider;
use Illuminate\Http\UploadedFile;

/**
 * Interface Slidertory.
 */
interface SliderRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function nextUrutan();

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(Slider $post, array $input, UploadedFile $image = null, UploadedFile $image_mobile = null);

  public function destroy(Slider $slide);
}