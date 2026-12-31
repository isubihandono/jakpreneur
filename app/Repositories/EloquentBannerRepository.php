<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Banner;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\BannerRepository;

/**
 * Class EloquentBannerRepository.
 */
class EloquentBannerRepository extends EloquentBaseRepository implements BannerRepository
{
  public function __construct(Banner $banner)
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

  /**
   * @param array $ids
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);
    return $query;
  }

  /**
   * @param array $ids
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      /** @var Banner[] $banners */
      $banners = $query->get();

      foreach ($banners as $banner) {
        $this->destroy($banner);
      }

      return true;
    });

    return true;
  }

  /**
   * @param array $ids
   *
   * @throws \Throwable
   * @throws \Exception
   *
   * @return mixed
   */
  public function batchActivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if (Gate::check('Manage Content')) {
        if ($query->update(['active' => true])) {
          return true;
        }
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if (Gate::check('Manage Content')) {
        if ($query->update(['active' => false])) {
          return true;
        }
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(Banner $banner, array $input, UploadedFile $image = null)
  {
    if ($banner->exists) {
      if (!Gate::check('Manage Content')) {
        throw new GeneralException('Simpan banner gagal');
      }
    }

    DB::transaction(function () use ($banner, $input, $image) {
      if (!$banner->save()) {
        throw new GeneralException('Simpan banner gagal');
      }

      $currentBannerImage = $banner->getMedia('banner_image')->first();

      // Delete current image if replaced or delete asking
      if ($currentBannerImage && ($image || !$input['has_banner_image'])) {
        $currentBannerImage->delete();
      }

      if ($image) {
        $banner->addMedia($image)
          ->toMediaCollection('banner_image');
      }

      return true;
    });

    return true;
  }

  public function destroy(Banner $banner)
  {
    if (!$banner->delete()) {
      throw new GeneralException('Error Delete Banner');
    }

    return true;
  }

}
