<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaPerizinan;
use Illuminate\Http\UploadedFile;

/**
 * Interface PesertaPerizinantory.
 */
interface PesertaPerizinanRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(PesertaPerizinan $peserta_perizinan, array $input);

  public function destroy(PesertaPerizinan $peserta_perizinan);
}
