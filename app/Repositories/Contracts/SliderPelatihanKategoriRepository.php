<?php

namespace App\Repositories\Contracts;

use App\Models\SliderPelatihanKategori;
use Illuminate\Http\UploadedFile;

/**
 * Interface SliderPelatihantory.
 */
interface SliderPelatihanKategoriRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(SliderPelatihanKategori $slide, array $input, UploadedFile $image = null);

  public function destroy(SliderPelatihanKategori $slide);
}
