<?php

namespace App\Repositories;

use App\Exceptions\GeneralException;
use App\Models\KriteriaKurasi;
use App\Models\KriteriaKurasiDetail;
use App\Repositories\Contracts\KriteriaKurasiRepository;
use DB, Gate;
use Illuminate\Http\UploadedFile;

/**
 * Class EloquentKolaboratorRepository.
 */
class EloquentKriteriaKurasiRepository extends EloquentBaseRepository implements KriteriaKurasiRepository
{
  /**
   * EloquentKriteriaKurasiRepository constructor.
   *
   * @param KriteriaKurasi
   */
  public function __construct(KriteriaKurasi $item)
  {
    parent::__construct($item);
  }

  public function save(KriteriaKurasi $item, array $input, UploadedFile $image = null, $withDetail = true)
  {
    if ($item->exists) {
      if (!Gate::check('Manage Referensi')) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }
    }

    DB::transaction(function () use ($item, $input, $image, $withDetail) {
      if (!$item->save()) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }

      $currentImage = $item->getMedia('kriteria_kurasi')->first();

      if($withDetail) {
        if($item) {
          foreach ($input['details'] as $key => $value) {
            KriteriaKurasiDetail::create([
              'kriteria_id' => $item->id,
              'nama' => $value
            ]);
          }
        }
      }

      // Delete current image if replaced or delete asking
      if ($currentImage && ($image || !$input['has_image'])) {
        $currentImage->delete();
      }

      if ($image) {
        $item->addMedia($image)
          ->toMediaCollection('kriteria_kurasi');
      }

      return true;
    });

    return true;
  }

  /**
   * @param KriteriaKurasi $item
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(KriteriaKurasi $item)
  {
    if (!$item->delete()) {
      throw new GeneralException('Error Delete Kriteria Kurasi');
    }

    return true;
  }

  public function saveDetail(KriteriaKurasiDetail $item, array $input)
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

  public function dropDetail(KriteriaKurasiDetail $item)
  {
    if (!$item->delete()) {
      throw new GeneralException('Error Delete Detail Kriteria Kurasi');
    }

    return true;
  }
}
