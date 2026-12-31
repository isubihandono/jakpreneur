<?php

namespace App\Repositories\Contracts;

use App\Models\Fasilitas;
use App\Models\FasilitasLaporanKeuangan;
use Illuminate\Http\UploadedFile;

/**
 * Interface FasilitasRepository.
 */
interface FasilitasLaporanKeuanganRepository extends BaseRepository
{
  public function saveLaporanKeuangan(FasilitasLaporanKeuangan $post, array $input, UploadedFile $image = null);

  public function destroyLaporanKeuangan(FasilitasLaporanKeuangan $keuangan);

  public function batchActivateLaporanKeuangan(array $ids);

  public function batchDeactivateLaporanKeuangan(array $ids);


}
