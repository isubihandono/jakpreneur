<?php

namespace App\Repositories\Contracts;

use App\Models\PendampingDokumen;
use Illuminate\Http\UploadedFile;

/**
 * Interface PendampingDokumentory.
 */
interface PendampingDokumenRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(PendampingDokumen $record, array $input, UploadedFile $file = null);

  public function destroy(PendampingDokumen $record);
}
