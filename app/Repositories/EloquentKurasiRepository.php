<?php

namespace App\Repositories;

use DB;
use App\Models\Kurasi;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KurasiRepository;
use Illuminate\Support\Facades\Hash;

/**
 * Class EloquentKurasiRepository.
 */
class EloquentKurasiRepository extends EloquentBaseRepository implements KurasiRepository
{
  /**
   * EloquentKurasiRepository constructor.
   *
   * @param Kurasi $kurasi
   */
  public function __construct(Kurasi $kurasi)
  {
    parent::__construct($kurasi);
  }

  public function activate($id)
  {
    $kurasi = $this->model->find($id);
    if ($kurasi)
    {
      $kurasi->update(['active', true]);
      $user = $kurasi->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
  }

  public function deactivate($id)
  {
    $kurasi = $this->model->find($id);
    if ($kurasi)
    {
      $kurasi->update(['active', false]);
      $user = $kurasi->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    return false;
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

  public function save(Kurasi $kurasi, array $input, UploadedFile $image_banner = null)
  {
    $result = DB::transaction(function () use ($kurasi, $input, $image_banner) {
      if (!$kurasi->save()) {
        throw new GeneralException('Simpan Kurasi Gagal!');
      }

      $currentBanner = $kurasi->getMedia('banner_kurasi')->first();

      // Delete current image if replaced or delete asking
      if ($currentBanner && ($image_banner || !$input['has_image_banner'])) {
        $currentBanner->delete();
      }

      if ($image_banner) {
        $kurasi->addMedia($image_banner)
          ->toMediaCollection('banner_kurasi');
      }

      return $kurasi;
    });

    return $result;
  }

  public function update(Kurasi $kurasi, array $input, UploadedFile $image = null)
  {
    $kurasi->update($input);

    if (!$kurasi) {
      throw new GeneralException('Error Edit Kurasi');
    }

    return $kurasi;
  }

  /**
   * @param Events $kurasi
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(Kurasi $kurasi)
  {
    if (!$kurasi->delete()) {
      throw new GeneralException('Error Delete Kurasi');
    }

    return true;
  }
}
