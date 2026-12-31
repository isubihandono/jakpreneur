<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Acara;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\AcaraRepository;

/**
 * Class EloquentKolaboratorRepository.
 */
class EloquentAcaraRepository extends EloquentBaseRepository implements AcaraRepository
{
  /**
   * EloquentAcaraRepository constructor.
   *
   * @param Acara
   */
  public function __construct(Acara $item)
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
  private function batchQuery(array $id)
  {
    $query = $this->query()->whereIn('id', $id);
    return $query;
  }

  /**
   * @param array $id
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $id)
  {
    DB::transaction(function () use ($id) {
      $query = $this->batchQuery($id);

      /** @var Acara[] $items */
      $items = $query->get();

      foreach ($items as $item) {
        $this->destroy($item);
      }

      return true;
    });

    return true;
  }

  /**
   * @param array $id
   *
   * @throws \Throwable
   * @throws \Exception
   *
   * @return mixed
   */
  public function batchActivate(array $id)
  {
    DB::transaction(function () use ($id) {
      $query = $this->batchQuery($id);

      if (Gate::check('Manage Content')) {
        if ($query->update(['active' => true])) {
          return true;
        }
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $id)
  {
    DB::transaction(function () use ($id) {
      $query = $this->batchQuery($id);

      if (Gate::check('Manage Content')) {
        if ($query->update(['active' => false])) {
          return true;
        }
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(Acara $item, array $input, UploadedFile $image = null)
  {
    // dd($input)
    if ($item->exists) {
      if (!Gate::check('Manage Content')) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }
    }

    DB::transaction(function () use ($item, $input, $image) {
      if (!$item->save()) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }

      $logoImage = $item->getMedia('acara')->first();

      // Delete current image if replaced or delete asking
      if ($logoImage && ($image || !$input['has_logo_image'])) {
        $logoImage->delete();
      }

      if ($image) {
        $item->addMedia($image)
          ->toMediaCollection('acara');
      }

      return true;
    });

    return true;
  }

  /**
   * @param Acara $item
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Acara $item)
  {
    if (!$item->delete()) {
      throw new GeneralException('Error Delete Kolaborator');
    }

    return true;
  }
}
