<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\SliderKeuanganKategori;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\SliderKeuanganKategoriRepository;

/**
 * Class EloquentSliderKeuanganRepository.
 */
class EloquentSliderKeuanganKategoriRepository extends EloquentBaseRepository implements SliderKeuanganKategoriRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param SliderKeuanganKategori                                              $slide
   */
  public function __construct(SliderKeuanganKategori $slide)
  {
    parent::__construct($slide);
  }

  public function activate($id)
  {
    $slide = $this->model->find($id);
    return $slide ? $slide->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $slide = $this->model->find($id);
    return $slide ? $slide->update(['active', false]) : null;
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

      
      $slides = $query->get();

      foreach ($slides as $slide) {
        $this->destroy($slide);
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

  public function save(SliderKeuanganKategori $slide, array $input, UploadedFile $image = null, UploadedFile $image_mobile = null)
  {
    if ($slide->exists) {
      if (!Gate::check('Manage Content')) {
        throw new GeneralException(__('exceptions.backend.slides.save'));
      }
    }

    DB::transaction(function () use ($slide, $input, $image, $image_mobile) {
      if (!$slide->save()) {
        throw new GeneralException(__('exceptions.backend.slides.save'));
      }

      $currentSlideImage = $slide->getMedia('slide keuangan')->first();
      $currentSlideImageMobile = $slide->getMedia('slide keuangan mobile')->first();

            // Delete current image if replaced or delete asking
      if ($currentSlideImage && ($image || !$input['has_slide_image'])) {
        $currentSlideImage->delete();
      }

      if ($currentSlideImageMobile && ($image_mobile || !$input['has_slide_image_mobile'])) {
        $currentSlideImageMobile->delete();
      }

      if ($image) {
        $slide->addMedia($image)
          ->toMediaCollection('slide keuangan');
      }
      if ($image_mobile) {
        $slide->addMedia($image_mobile)
          ->toMediaCollection('slide keuangan mobile');
      }

      return true;
    });

    return true;
  }

  /**
   * @param SliderKeuangan $slide
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(SliderKeuanganKategori $slide)
  {
    if (!$slide->delete()) {
      throw new GeneralException('Error Delete Slide Keuangan');
    }

    return true;
  }

}
