<?php

namespace App\Repositories\Contracts;

use App\Models\Penyelenggara;

// use Illuminate\Http\UploadedFile;

/**
 * Interface Acara.
 */
interface PenyelenggaraRepository extends BaseRepository
{
  // public function activate($id);

  // public function deactivate($id);

  public function batchDestroy(array $id);

  // public function batchActivate(array $id);

  // public function batchDeactivate(array $id);

  public function save(Penyelenggara $item, array $input);

  public function destroy(Penyelenggara $item);
}
