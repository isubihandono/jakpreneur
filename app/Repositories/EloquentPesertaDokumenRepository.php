<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PesertaDokumen;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PesertaDokumenRepository;

/**
 * Class EloquentPesertaDokumenRepository.
 */
class EloquentPesertaDokumenRepository extends EloquentBaseRepository implements PesertaDokumenRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaDokumen                                              $peserta_dok
   */
  public function __construct(PesertaDokumen $peserta_dok)
  {
    parent::__construct($peserta_dok);
  }

  public function activate($id)
  {
    $peserta_dok = $this->model->find($id);
    return $peserta_dok ? $peserta_dok->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $peserta_dok = $this->model->find($id);
    return $peserta_dok ? $peserta_dok->update(['active', false]) : null;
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
      try {
        $query = $this->batchQuery($ids);

        /** @var PesertaDokumen[] $peserta_doks */
        $peserta_doks = $query->get();

        foreach ($peserta_doks as $peserta_dok) {
          $this->destroy($peserta_dok);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Delete Error! ' . $ex->getMessage());
      }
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
      try {
        $query = $this->batchQuery($ids);

        $rows = $query->get();

        foreach ($rows as $row) {
          $row->update(['active' => true]);
        }
        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Activate Error! ' . $ex->getMessage());
      }
    });

    return true;
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      try {
        $query = $this->batchQuery($ids);

        $rows = $query->get();

        foreach ($rows as $row) {
          $row->update(['active' => false]);
        }
        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Deactivate Error! ' . $ex->getMessage());
      }
    });

    return true;
  }

  public function save(PesertaDokumen $peserta_dok, array $input, UploadedFile $file = null)
  {
    DB::transaction(function () use ($peserta_dok, $input, $file) {
      if (!$peserta_dok->save()) {
        throw new GeneralException('Simpan Dokumen Peserta GAGAL!');
      }

            // Dokumen Peserta image
      /** @var Media $currentDok */
      $currentDok = $peserta_dok->getMedia('dokumen peserta')->first();

            // Delete current file if replaced or delete asking
      if ($currentDok && $file) {
        $currentDok->delete();
      }

      if ($file) {
        $peserta_dok->addMedia($file)
          ->toMediaCollection('dokumen peserta');
      }

      return true;
    });

    return true;
  }

  /**
   * @param PesertaDokumen $peserta_dok
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaDokumen $peserta_dok)
  {
    if (!$peserta_dok->delete()) {
      throw new GeneralException('Error Delete Dokumen Peserta');
    }

    return true;
  }

}
