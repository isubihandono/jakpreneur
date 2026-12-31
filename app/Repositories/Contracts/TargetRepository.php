<?php

namespace App\Repositories\Contracts;

use App\Models\Target;
use App\Models\TargetHistory;

/**
 * Interface Target.
 */
interface TargetRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function nextUrutan();

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(Target $target, array $input);

  public function destroy(Target $target);

  public function cekData($skpd_id, $tahun);

  public function getData($skpd_id, $tahun);
}
