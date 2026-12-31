<?php

namespace App\Repositories\Contracts;

use App\Models\Fasilitas;
use App\Models\FasilitasLaporanKeuangan;
use Illuminate\Http\UploadedFile;

/**
 * Interface FasilitasRepository.
 */
interface FasilitasRepository extends BaseRepository
{
  public function savePerizinan(Fasilitas $post, array $input, UploadedFile $image = null);

  public function destroyPerizinan(Fasilitas $perizinan);

  public function batchDestroyPerizinan(array $ids);

  public function batchActivatePerizinan(array $ids);

  public function batchDeactivatePerizinan(array $ids);

}