<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Fasilitas;
use App\Repositories\Contracts\FasilitasRepository;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;

class EloquentFasilitasRepository extends EloquentBaseRepository implements FasilitasRepository
{
  public function __construct(Fasilitas $fasilitas)
  {
    parent::__construct($fasilitas);

  }

  public function savePerizinan(Fasilitas $fasilitas, array $input, UploadedFile $image = null)
  {
    if ($fasilitas->exists) {
      if (!Gate::check('Manage Content')) {
        throw new GeneralException('Simpan fasilitas perizinan gagal');
      }
    }

    DB::transaction(function () use ($fasilitas, $input, $image) {
      if (!$fasilitas->save()) {
        throw new GeneralException('Simpan fasilitas perizinan gagal');
      }

      $currentFasilitasPerizinanImage = $fasilitas->getMedia('fasilitas_perizinan_image')->first();

      // Delete current image if replaced or delete asking
      if ($currentFasilitasPerizinanImage && ($image || !$input['has_fasilitas_perizinan_image'])) {
        $currentFasilitasPerizinanImage->delete();
      }

      if ($image) {
        $fasilitas->addMedia($image)
          ->toMediaCollection('fasilitas_perizinan_image');
      }

      return true;
    });

    return true;
  }

  public function destroyPerizinan(Fasilitas $perizinan)
  {
    if (!$perizinan->delete()) {
      throw new GeneralException('Error Delete Fasilitas Perizinan !');
    }

    return true;
  }

  public function batchDestroyPerizinan(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      /** @var Fasilitas[] $slides */
      $slides = $query->get();

      foreach ($perizinan as $perizinan) {
        $this->destroy($perizinan);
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
  public function batchActivatePerizinan(array $ids)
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

  public function batchDeactivatePerizinan(array $ids)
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

}
