<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PesertaRealisasiTahapan;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PesertaRealisasiTahapanRepository;

/**
 * Class EloquentPesertaRealisasiTahapanRepository.
 */
class EloquentPesertaRealisasiTahapanRepository extends EloquentBaseRepository implements PesertaRealisasiTahapanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaRealisasiTahapan                                              $peserta_realisasi
   */
  public function __construct(PesertaRealisasiTahapan $peserta_realisasi)
  {
    parent::__construct($peserta_realisasi);
  }

  public function activate($id)
  {
    $peserta_realisasi = $this->model->find($id);
    return $peserta_realisasi ? $peserta_realisasi->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $peserta_realisasi = $this->model->find($id);
    return $peserta_realisasi ? $peserta_realisasi->update(['active', false]) : null;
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

        /** @var PesertaRealisasiTahapan[] $peserta_realisasis */
        $peserta_realisasis = $query->get();

        foreach ($peserta_realisasis as $peserta_realisasi) {
          $this->destroy($peserta_realisasi);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Activate Error! ' . $ex->getMessage());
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

  public function save(PesertaRealisasiTahapan $peserta_realisasi, array $input, UploadedFile $file = null)
  {
    DB::transaction(function () use ($peserta_realisasi, $input, $file) {
      if (!$peserta_realisasi->save()) {
        throw new GeneralException('Simpan Realisasi Peserta GAGAL!');
      }

            // Realisasi Peserta image/file
      /** @var Media $currentDok */
      $currentDok = $peserta_realisasi->getMedia('realisasi peserta')->first();

            // Delete current file if replaced or delete asking
      if ($currentDok && $file) {
        $currentDok->delete();
      }

      if ($file) {
        $peserta_realisasi->addMedia($file)
          ->toMediaCollection('realisasi peserta');
      }

      return true;
    });

    return true;
  }

  /**
   * @param PesertaRealisasiTahapan $peserta_realisasi
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaRealisasiTahapan $peserta_realisasi)
  {
    if (!$peserta_realisasi->delete()) {
      throw new GeneralException('Error Delete Realisasi Peserta');
    }

    return true;
  }

}
