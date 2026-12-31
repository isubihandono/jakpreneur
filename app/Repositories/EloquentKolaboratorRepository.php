<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Kolaborator;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KolaboratorRepository;

/**
 * Class EloquentKolaboratorRepository.
 */
class EloquentKolaboratorRepository extends EloquentBaseRepository implements KolaboratorRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param Kolaborator                                              $item
   */
  public function __construct(Kolaborator $item)
  {
    parent::__construct($item);
  }

  public function activate($id)
  {
    $item = $this->model->find($id);
    return $item ? $item->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $item = $this->model->find($id);
    return $item ? $item->update(['active', false]) : null;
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

      /** @var Kolaborator[] $items */
      $items = $query->get();

      foreach ($items as $item) {
        $this->destroy($item);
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

  public function save(Kolaborator $item, array $input, UploadedFile $image = null)
  {
    if ($item->exists) {
      if (!Gate::check('Manage Content')) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }
    }

    DB::transaction(function () use ($item, $input, $image) {
      if (!$item->save()) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }

      $logoImage = $item->getMedia('kolaborator logo')->first();

            // Delete current image if replaced or delete asking
      if ($logoImage && ($image || !$input['has_logo_image'])) {
        $logoImage->delete();
      }

      if ($image) {
        $item->addMedia($image)
          ->toMediaCollection('kolaborator logo');
      }

      return true;
    });

    return true;
  }

  /**
   * @param Kolaborator $item
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Kolaborator $item)
  {
    if (!$item->delete()) {
      throw new GeneralException('Error Delete Kolaborator');
    }

    return true;
  }

}
