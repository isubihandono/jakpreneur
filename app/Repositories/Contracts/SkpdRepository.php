<?php

namespace App\Repositories\Contracts;

use App\Models\Skpd;

/**
 * Interface Skpdtory.
 */
interface SkpdRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(Skpd $skpd, array $input);

  public function destroy(Skpd $skpd);
}
