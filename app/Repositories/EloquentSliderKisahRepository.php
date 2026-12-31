<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\SliderKisah;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\SliderKisahRepository;

/**
 * Class EloquentSliderKisahRepository.
 */
class EloquentSliderKisahRepository extends EloquentBaseRepository implements SliderKisahRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param SliderKisah                                              $slide
   */
  public function __construct(SliderKisah $slide)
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

      /** @var SliderKisah[] $slides */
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

  public function save(SliderKisah $slide, array $input, UploadedFile $image = null)
  {
    if ($slide->exists) {
      if (!Gate::check('Manage Content')) {
        throw new GeneralException(__('exceptions.backend.slides.save'));
      }
    }

    DB::transaction(function () use ($slide, $input, $image) {
      if (!$slide->save()) {
        throw new GeneralException(__('exceptions.backend.slides.save'));
      }

      $currentSlideImage = $slide->getMedia('slide kisah')->first();

            // Delete current image if replaced or delete asking
      if ($currentSlideImage && ($image || !$input['has_slide_image'])) {
        $currentSlideImage->delete();
      }

      if ($image) {
        $slide->addMedia($image)
          ->toMediaCollection('slide kisah');
      }

      return true;
    });

    return true;
  }

  /**
   * @param SliderKisah $slide
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(SliderKisah $slide)
  {
    if (!$slide->delete()) {
      throw new GeneralException('Error Delete Slide Kisah');
    }

    return true;
  }

}
