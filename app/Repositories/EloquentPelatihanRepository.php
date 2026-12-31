<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Pelatihan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PelatihanRepository;
use Illuminate\Http\UploadedFile;

/**
 * Class EloquentPelatihanRepository.
 */
class EloquentPelatihanRepository extends EloquentBaseRepository implements PelatihanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param Pelatihan                                              $pelatihan
   */
  public function __construct(Pelatihan $pelatihan)
  {
    parent::__construct($pelatihan);
  }

  public function activate($id)
  {
    $pelatihan = $this->model->find($id);
    return $pelatihan ? $pelatihan->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $pelatihan = $this->model->find($id);
    return $pelatihan ? $pelatihan->update(['active', false]) : null;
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

      $pelatihans = $query->get();

      foreach ($pelatihans as $pelatihan) {
        $this->destroy($pelatihan);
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

      if ($query->update(['active' => true])) {
        return true;
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if ($query->update(['active' => false])) {
        return true;
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  /**
   * @param Pelatihan  $pelatihan
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\Pelatihan
   */
  public function save(Pelatihan $pelatihan, array $input, UploadedFile $file = null, UploadedFile $image_banner = null)
  {
    DB::transaction(function () use ($pelatihan, $input, $image_banner, $file) {
      if (!$pelatihan->save()) {
        // throw new GeneralException('Pelatihan tersebut tidak bisa disimpan!');
        return false;
      }
      /** @var Media $currentDok */
      $currentDok = $pelatihan->getMedia('banner pelatihan')->first();

      // Delete current file if replaced or delete asking
      if ($currentDok && $file) {
        $currentDok->delete();
      }

      if ($file) {
        $pelatihan->addMedia($file)
          ->toMediaCollection('banner pelatihan');
      }

      $banner_image = $pelatihan->getMedia('banner pelatihan')->first();

      // Delete current image if replaced or delete asking
      if ($banner_image && ($image_banner || !$input['has_image_banner'])) {
        $banner_image->delete();
      }

      if ($image_banner) {
        $pelatihan->addMedia($image_banner)
          ->toMediaCollection('banner pelatihan');
      }

      try {
        //satu pelatihan hanya untuk satu kelompok sasaran
        if (isset($input['kelompok_sasaran'])) {
          //check first if there are removed or added item
          $current = $pelatihan->kelompokSasarans->pluck('id');
          $remove = $current->filter(function ($item) use ($input) {
            return !in_array($item, [$input['kelompok_sasaran']]);
          });
          $new = collect([$input['kelompok_sasaran']]);
          $ks = $current->toArray();
          $added = $new->filter(function ($item) use ($ks) {
            return !in_array($item, $ks);
          });
          if ($remove->count() > 0) {
            $pelatihan->kelompokSasarans()->detach($remove->toArray());
          }
          if ($added->count() > 0) {
            $pelatihan->kelompokSasarans()->attach($added->toArray());
          }
        }
      } catch (\Exception $ex) {
        \Log::debug('Error simpan pelatihan! ' . $ex->getMessage());
        return false;
      }

      // return true;
      return $pelatihan;
    });

    return true;
  }

  /**
   * @param Pelatihan $pelatihan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Pelatihan $pelatihan)
  {
    if (!$pelatihan->delete()) {
      throw new GeneralException('Error Delete Pelatihan');
    }

    return true;
  }

}
