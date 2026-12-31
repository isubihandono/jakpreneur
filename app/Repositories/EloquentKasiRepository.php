<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\RefTtdWuib;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KasiRepository;

/**
 * Class EloquentKasiRepository.
 */
class EloquentKasiRepository extends EloquentBaseRepository implements KasiRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param RefTtdWuib                                              $slide
   */
  public function __construct(RefTtdWuib $slide)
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

      /** @var RefTtdWuib[] $slides */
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

      if (Gate::check('Manage Video Pemasaran')) {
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

      if (Gate::check('Manage Video Pemasaran')) {
        if ($query->update(['active' => false])) {
          return true;
        }
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(RefTtdWuib $RefTtdWuib, array $input, UploadedFile $file = null)
  {
    if ($RefTtdWuib->exists) {
      if (!Gate::check('Manage Video Pemasaran')) {
        throw new GeneralException('Error input Video Pemasaran');
      }
    }

    DB::transaction(function () use ($RefTtdWuib, $input, $file) {
      if (!$RefTtdWuib->save()) {
        throw new GeneralException('Error input video pemasaran');
      }

      if($input['type'] == 1) {
        $currentSlideImage = $RefTtdWuib->getMedia('slide RefTtdWuib')->first();

        // Delete current image if replaced or delete asking
        if ($currentSlideImage && ($file || !$input['has_slide_file'])) {
          $currentSlideImage->delete();
        }

        if ($file) {
          $RefTtdWuib->addMedia($file)
            ->toMediaCollection('slide RefTtdWuib');
        }
      }
      else {
        $currentFileMateri = $RefTtdWuib->getMedia('materi_RefTtdWuib')->first();

        // Delete current image if replaced or delete asking
        if ($currentFileMateri && ($file || !$input['has_file_materi'])) {
          $currentFileMateri->delete();
        }

        $name = md5($RefTtdWuib->id);
        $ext  = $file->getClientOriginalExtension();
        if ($file) {
          $RefTtdWuib->addMedia($file)
            ->usingFileName("$name.$ext")
            ->toMediaCollection('materi_RefTtdWuib');
        }
      }

      return true;
    });

    return true;
  }

  /**
   * @param RefTtdWuib $slide
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(RefTtdWuib $slide)
  {
    if (!$slide->delete()) {
      throw new GeneralException('Error Delete Video Pemasaran');
    }

    return true;
  }

}
