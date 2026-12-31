<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaKelompokSasaran;


/**
 * Interface TagRepository.
 */
interface PendampingPesertaRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(array $pendamping, array $input);

  public function destroy(PesertaKelompokSasaran $pks);
}
