<?php

namespace App\Repositories\Contracts;

use App\Models\Acara;
use Illuminate\Http\UploadedFile;

/**
 * Interface Acara.
 */
interface AcaraRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $id);

  public function batchActivate(array $id);

  public function batchDeactivate(array $id);

  public function save(Acara $item, array $input, UploadedFile $image = null);

  public function destroy(Acara $item);
}
