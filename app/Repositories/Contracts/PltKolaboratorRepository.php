<?php

namespace App\Repositories\Contracts;

use App\Models\PltKolaborator;
use Illuminate\Http\UploadedFile;

/**
 * Interface pelatihan kolaborator.
 */
interface PltKolaboratorRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $id);

  public function batchActivate(array $id);

  public function batchDeactivate(array $id);

  public function save(PltKolaborator $item, array $input, UploadedFile $image = null);

  public function saveKsbb(PltKolaborator $item, array $input);

  public function destroy(PltKolaborator $item);
}
