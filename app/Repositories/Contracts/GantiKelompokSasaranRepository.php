<?php

namespace App\Repositories\Contracts;

use App\Models\GantiKelompokSasaran;

/**
 * Interface GantiKelompokSasarantory.
 */
interface GantiKelompokSasaranRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(GantiKelompokSasaran $model, array $input);

  public function destroy(GantiKelompokSasaran $model);
}
