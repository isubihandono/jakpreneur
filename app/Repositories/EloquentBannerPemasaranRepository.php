<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\BannerPemasaran;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\BannerPemasaranRepository;

/**
 * Class EloquentBannerPemasaranRepository.
 */
class EloquentBannerPemasaranRepository extends EloquentBaseRepository implements BannerPemasaranRepository
{
  public function __construct(BannerPemasaran $banner)
  {
    parent::__construct($banner);
  }

  public function activate($id)
  {
    $banner = $this->model->find($id);
    return $banner ? $banner->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $banner = $this->model->find($id);
    return $banner ? $banner->update(['active', false]) : null;
  }

  public function nextUrutan()
  {
    $current = $this->query()->max('urutan');
    return $current + 1;
  }

  public function save(BannerPemasaran $banner, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($banner, $input, $image) {
      if (!$banner->save()) {
        throw new GeneralException('Simpan banner gagal');
      }

      $currentBannerImage = $banner->getMedia('banner_pemasaran_image')->first();

      // Delete current image if replaced or delete asking
      if ($currentBannerImage && ($image || !$input['has_image'])) {
        $currentBannerImage->delete();
      }

      if ($image) {
        $banner->addMedia($image)
          ->toMediaCollection('banner_pemasaran_image');
      }

      return true;
    });

    return true;
  }

  public function destroy(BannerPemasaran $banner)
  {
    if (!$banner->delete()) {
      throw new GeneralException('Error hapus banner');
    }

    return true;
  }

}
