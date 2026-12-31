<?php

namespace App\Repositories\Contracts;

use App\Models\JenisDokumen;

/**
 * Interface JenisDokumentory.
 */
interface JenisDokumenRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(JenisDokumen $jenis_dok, array $input);

  public function destroy(JenisDokumen $jenis_dok);
}
