<?php

namespace App\Repositories\Contracts;

use App\Models\JenisPerizinan;

/**
 * Interface JenisPerizinantory.
 */
interface JenisPerizinanRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(JenisPerizinan $jenis_izin, array $input);

  public function destroy(JenisPerizinan $jenis_izin);
}
