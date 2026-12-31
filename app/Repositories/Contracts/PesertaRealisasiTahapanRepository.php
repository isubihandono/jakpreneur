<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaRealisasiTahapan;
use Illuminate\Http\UploadedFile;

/**
 * Interface PesertaRealisasiTahapantory.
 */
interface PesertaRealisasiTahapanRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(PesertaRealisasiTahapan $peserta_realisasi, array $input, UploadedFile $file = null);

  public function destroy(PesertaRealisasiTahapan $peserta_realisasi);
}
