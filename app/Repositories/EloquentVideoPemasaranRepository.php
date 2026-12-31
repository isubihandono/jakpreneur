<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\VideoPemasaran;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\VideoPemasaranRepository;

/**
 * Class EloquentVideoPemasaranRepository.
 */
class EloquentVideoPemasaranRepository extends EloquentBaseRepository implements VideoPemasaranRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param SliderKVideoPemasaranisah                                              $slide
   */
  public function __construct(VideoPemasaran $slide)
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

      /** @var VideoPemasaran[] $slides */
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

  public function save(VideoPemasaran $slide, array $input, UploadedFile $image = null)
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

      $currentSlideImage = $slide->getMedia('video pemasaran')->first();

            // Delete current image if replaced or delete asking
      if ($currentSlideImage && ($image || !$input['has_slide_image'])) {
        $currentSlideImage->delete();
      }

      if ($image) {
        $slide->addMedia($image)
          ->toMediaCollection('video pemasaran');
      }

      return true;
    });

    return true;
  }

  /**
   * @param VideoPemasaran $slide
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(VideoPemasaran $slide)
  {
    if (!$slide->delete()) {
      throw new GeneralException('Error Delete Video Pemasaran');
    }

    return true;
  }

}
