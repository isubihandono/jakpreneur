<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\InkubasiUsaha;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\InkubasiUsahaRepository;

/**
 * Class EloquentKolaboratorRepository.
 */
class EloquentInkubasiUsahaRepository extends EloquentBaseRepository implements InkubasiUsahaRepository
{
  /**
   * EloquentInkubasiUsahaRepository constructor.
   *
   * @param InkubasiUsaha
   */
  public function __construct(InkubasiUsaha $item)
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

  public function save(InkubasiUsaha $item, array $input, UploadedFile $image = null)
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

      $currentImage = $item->getMedia('inkubasi_usaha')->first();

      // Delete current image if replaced or delete asking
      if ($currentImage && ($image || !$input['has_image'])) {
        $currentImage->delete();
      }

      if ($image) {
        $item->addMedia($image)
          ->toMediaCollection('inkubasi_usaha');
      }

      return true;
    });

    return true;
  }

  /**
   * @param InkubasiUsaha $item
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(InkubasiUsaha $item)
  {
    if (!$item->delete()) {
      throw new GeneralException('Error Delete Inkubasi Usaha');
    }

    return true;
  }
}
