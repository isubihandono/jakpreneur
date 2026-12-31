<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Elearning;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\ElearningRepository;

/**
 * Class EloquentElearningRepository.
 */
class EloquentElearningRepository extends EloquentBaseRepository implements ElearningRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param Elearning                                              $slide
   */
  public function __construct(Elearning $slide)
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

      /** @var Elearning[] $slides */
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

      if (Gate::check('Manage Elearning')) {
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

      if (Gate::check('Manage Elearning')) {
        if ($query->update(['active' => false])) {
          return true;
        }
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(Elearning $elearning, array $input, UploadedFile $file = null)
  {
    if ($elearning->exists) {
      if (!Gate::check('Manage Elearning')) {
        throw new GeneralException('Error input elearning');
      }
    }

    DB::transaction(function () use ($elearning, $input, $file) {
      if (!$elearning->save()) {
        throw new GeneralException('Error input elearning');
      }

      if($input['type'] == 1) {
        $currentSlideImage = $elearning->getMedia('slide elearning')->first();

        // Delete current image if replaced or delete asking
        if ($currentSlideImage && ($file || !$input['has_slide_file'])) {
          $currentSlideImage->delete();
        }

        if ($file) {
          $elearning->addMedia($file)
            ->toMediaCollection('slide elearning');
        }
      }
      else {
        $currentFileMateri = $elearning->getMedia('materi_elearning')->first();

        // Delete current image if replaced or delete asking
        if ($currentFileMateri && ($file || !$input['has_file_materi'])) {
          $currentFileMateri->delete();
        }

        $name = md5($elearning->id);
        $ext  = $file->getClientOriginalExtension();
        if ($file) {
          $elearning->addMedia($file)
            ->usingFileName("$name.$ext")
            ->toMediaCollection('materi_elearning');
        }
      }

      return true;
    });

    return true;
  }

  /**
   * @param Elearning $slide
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Elearning $slide)
  {
    if (!$slide->delete()) {
      throw new GeneralException('Error Delete Slide Elearning');
    }

    return true;
  }

}
