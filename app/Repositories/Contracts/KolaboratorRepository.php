<?php

namespace App\Repositories\Contracts;

use App\Models\Kolaborator;
use Illuminate\Http\UploadedFile;

/**
 * Interface Kolaboratortory.
 */
interface KolaboratorRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(Kolaborator $item, array $input, UploadedFile $image = null);

  public function destroy(Kolaborator $item);
}
