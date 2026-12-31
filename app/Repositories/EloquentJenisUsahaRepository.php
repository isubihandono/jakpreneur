<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\JenisUsaha;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\JenisUsahaRepository;
use Illuminate\Support\Facades\File;

/**
 * Class EloquentJenisUsahaRepository.
 */
class EloquentJenisUsahaRepository extends EloquentBaseRepository implements JenisUsahaRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param JenisUsaha                                              $jenis_usaha
   */
  public function __construct(JenisUsaha $jenis_usaha)
  {
    parent::__construct($jenis_usaha);
  }

  public function activate($id)
  {
    $jenis_usaha = $this->model->find($id);
    return $jenis_usaha ? $jenis_usaha->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $jenis_usaha = $this->model->find($id);
    return $jenis_usaha ? $jenis_usaha->update(['active', false]) : null;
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

      $jenis_usahas = $query->get();

      foreach ($jenis_usahas as $jenis_usaha) {
        $this->destroy($jenis_usaha);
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

      $rows = $query->get();

      foreach ($rows as $row) {
        $row->update(['active' => true]);
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $rows = $query->get();

      foreach ($rows as $row) {
        $row->update(['active' => false]);
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  /**
   * @param array $input
   *
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\JenisUsaha
   */
  public function store(array $input)
  {
    /** @var JenisUsaha $jenis_usaha */
    $jenis_usaha = $this->make($input);

    if (!$this->save($jenis_usaha, $input)) {
      throw new GeneralException('Error Create Jenis Usaha!');
    }

    return $jenis_usaha;
  }

  /**
   * @param JenisUsaha  $jenis_usaha
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\JenisUsaha
   */
  public function update(JenisUsaha $jenis_usaha, array $input)
  {
    $jenis_usaha->fill($input);

    if (!$this->save($jenis_usaha, $input)) {
      throw new GeneralException('Error Edit Jenis Usaha');
    }

    return $jenis_usaha;
  }

  /**
   * @param \App\Models\JenisUsaha $jenis_usaha
   * @param array            $input
   *
   * @throws \App\Exceptions\GeneralException
   *
   * @return bool
   */
  public function save(JenisUsaha $jenis_usaha, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($jenis_usaha, $input, $image) {
      if (!$jenis_usaha->save()) {
        throw new GeneralException('Error Create Jenis Usaha!');
      }

      $currentJenisUsaha = $jenis_usaha->getMedia('jenis_usaha_icon')->first();

      // Delete current image if replaced or delete asking
      if ($currentJenisUsaha && ($image || !$input['has_image'])) {
        if (File::exists($currentJenisUsaha->getPath())) unlink($currentJenisUsaha->getPath());

        $currentJenisUsaha->delete();
      }

      if ($image) {
        $jenis_usaha->addMedia($image)
          ->toMediaCollection('jenis_usaha_icon');
      }

      return true;
    });

    return true;
  }

  /**
   * @param JenisUsaha $jenis_usaha
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(JenisUsaha $jenis_usaha)
  {
    if (!$jenis_usaha->delete()) {
      throw new GeneralException('Error Delete Jenis Usaha');
    }

    return true;
  }

}
