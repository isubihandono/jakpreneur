<?php

namespace App\Repositories\Contracts;

use App\Models\SliderHero;
use Illuminate\Http\UploadedFile;

/**
 * Interface SliderHerotory.
 */
interface SliderHeroRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(SliderHero $slide, array $input, UploadedFile $image = null);

  public function destroy(SliderHero $slide);
}
