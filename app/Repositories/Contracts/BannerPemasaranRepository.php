<?php

namespace App\Repositories\Contracts;

use App\Models\BannerPemasaran;
use Illuminate\Http\UploadedFile;

/**
 * Interface BannerPemasaranRepository.
 */
interface BannerPemasaranRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function nextUrutan();

  public function save(BannerPemasaran $banner, array $input, UploadedFile $image = null);

  public function destroy(BannerPemasaran $banner);
}
