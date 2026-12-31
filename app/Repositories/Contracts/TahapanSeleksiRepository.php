<?php

namespace App\Repositories\Contracts;

use App\Models\TahapanSeleksi;

/**
 * Interface TahapanSeleksitory.
 */
interface TahapanSeleksiRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function nextUrutan();

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(TahapanSeleksi $tahapan, array $input);

  public function destroy(TahapanSeleksi $tahapan);
}
