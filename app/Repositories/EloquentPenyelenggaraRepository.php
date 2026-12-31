<?php

namespace App\Repositories;

use DB, Gate;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\Penyelenggara;
use App\Repositories\Contracts\PenyelenggaraRepository;

/**
 * Class EloquentKolaboratorRepository.
 */
class EloquentPenyelenggaraRepository extends EloquentBaseRepository implements PenyelenggaraRepository
{
  /**
   * EloquentAcaraRepository constructor.
   *
   * @param Penyelenggara
   */
  public function __construct(Penyelenggara $item)
  {
    parent::__construct($item);
  }

  // public function activate($id)
  // {
  //   $item = $this->model->find($id);
  //   return $item ? $item->update(['active', true]) : null;
  // }

  // public function deactivate($id)
  // {
  //   $item = $this->model->find($id);
  //   return $item ? $item->update(['active', false]) : null;
  // }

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

      /** @var Penyelenggara[] $items */
      $items = $query->get();

      foreach ($items as $item) {
        $this->destroy($item);
      }

      return true;
    });

    return true;
  }

  // /**
  //  * @param array $id
  //  *
  //  * @throws \Throwable
  //  * @throws \Exception
  //  *
  //  * @return mixed
  //  */
  // public function batchActivate(array $id)
  // {
  //   DB::transaction(function () use ($id) {
  //     $query = $this->batchQuery($id);

  //     if (Gate::check('Manage Referensi')) {
  //       if ($query->update(['active' => true])) {
  //         return true;
  //       }
  //     }

  //     throw new GeneralException('Batch Activate Error!');
  //   });
  // }

  // public function batchDeactivate(array $id)
  // {
  //   DB::transaction(function () use ($id) {
  //     $query = $this->batchQuery($id);

  //     if (Gate::check('Manage Referensi')) {
  //       if ($query->update(['active' => false])) {
  //         return true;
  //       }
  //     }

  //     throw new GeneralException('Batch Deactivate Error!');
  //   });
  // }

  public function save(Penyelenggara $item, array $input)
  {
    if ($item->exists) {
      if (!Gate::check('Manage Referensi')) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }
    }

    DB::transaction(function () use ($item, $input) {
      if (!$item->save()) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }

      return true;
    });

    return true;
  }

  /**
   * @param Penyelenggara $item
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Penyelenggara $item)
  {
    if (!$item->delete()) {
      throw new GeneralException('Error Delete Penyelenggara');
    }

    return true;
  }
}
