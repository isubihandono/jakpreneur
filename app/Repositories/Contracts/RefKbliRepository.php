<?php

namespace App\Repositories\Contracts;

use App\Models\RefKbli;

/**
 * Interface JenisUsahatory.
 */
interface RefKbliRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function store(array $input);
  public function save(RefKbli $refKbli, array $input);

  public function update(RefKbli $refKbli, array $input);

  public function destroy(RefKbli $refKbli, array $input);
}
