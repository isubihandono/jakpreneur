<?php

namespace App\Repositories;

use DB, Gate;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\FasilitasLaporanKeuangan;
use App\Repositories\Contracts\FasilitasLaporanKeuanganRepository;

class EloquentFasilitasLaporanKeuanganRepository extends EloquentBaseRepository implements FasilitasLaporanKeuanganRepository
{
  public function __construct(FasilitasLaporanKeuangan $fasilitasLaporanKeuangan)
  {
    parent::__construct($fasilitasLaporanKeuangan);
  }


  public function saveLaporanKeuangan(FasilitasLaporanKeuangan $fasilitasLaporanKeuangan, array $input, UploadedFile $image = null)
  {
    if ($fasilitasLaporanKeuangan->exists) {
      if (!Gate::check('Manage Content')) {
        throw new GeneralException('Simpan fasilitas laporan keuangan gagal');
      }
    }

    DB::transaction(function () use ($fasilitasLaporanKeuangan, $input, $image) {
      if (!$fasilitasLaporanKeuangan->save()) {
        throw new GeneralException('Simpan fasilitas laporan keuangan gagal');
      }

      $currentFasilitasLaporanKeuanganImage = $fasilitasLaporanKeuangan->getMedia('fasilitas_laporan_keuangan_image')->first();

      // Delete current image if replaced or delete asking
      if ($currentFasilitasLaporanKeuanganImage && ($image || !$input['has_fasilitas_laporan_keuangan_image'])) {
        $currentFasilitasLaporanKeuanganImage->delete();
      }

      if ($image) {
        $fasilitasLaporanKeuangan->addMedia($image)
          ->toMediaCollection('fasilitas_laporan_keuangan_image');
      }

      return true;
    });

    return true;
  }

  public function batchActivateLaporanKeuangan(array $ids)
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

  public function batchDeactivateLaporanKeuangan(array $ids)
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

  public function destroyLaporanKeuangan(FasilitasLaporanKeuangan $keuangan)
  {
    if (!$keuangan->delete()) {
      throw new GeneralException('Error Delete Fasilitas Laporan Keuangan !');
    }

    return true;
  }

}
