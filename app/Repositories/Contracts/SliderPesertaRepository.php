<?php

namespace App\Repositories\Contracts;

use App\Models\SliderPeserta;
use Illuminate\Http\UploadedFile;

/**
 * Interface SliderPesertatory.
 */
interface SliderPesertaRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(SliderPeserta $slide, array $input, UploadedFile $image = null);

  public function destroy(SliderPeserta $slide);
}
