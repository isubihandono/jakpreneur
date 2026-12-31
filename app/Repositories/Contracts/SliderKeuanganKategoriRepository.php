<?php

namespace App\Repositories\Contracts;

use App\Models\SliderKeuanganKategori;
use Illuminate\Http\UploadedFile;

/**
 * Interface SliderKeuangantory.
 */
interface SliderKeuanganKategoriRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(SliderKeuanganKategori $slide, array $input, UploadedFile $image = null);

  public function destroy(SliderKeuanganKategori $slide);
}
