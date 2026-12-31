<?php

namespace App\Repositories\Contracts;

use App\Models\SliderPlt;
use Illuminate\Http\UploadedFile;

/**
 * Interface pelatihan kolaborator.
 */
interface SliderPltRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $id);

  public function batchActivate(array $id);

  public function batchDeactivate(array $id);

  public function save(SliderPlt $item, array $input, UploadedFile $image = null);

  public function saveKsbb(SliderPlt $item, array $input);

  public function destroy(SliderPlt $item);
}
