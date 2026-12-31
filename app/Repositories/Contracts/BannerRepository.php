<?php

namespace App\Repositories\Contracts;

use App\Models\Banner;
use Illuminate\Http\UploadedFile;

/**
 * Interface BannerRepository.
 */
interface BannerRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function nextUrutan();

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(Banner $post, array $input, UploadedFile $image = null);

  public function destroy(Banner $banner);
}
