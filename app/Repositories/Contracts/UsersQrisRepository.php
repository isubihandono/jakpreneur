<?php

namespace App\Repositories\Contracts;

use App\Models\UsersQris;
use Illuminate\Http\UploadedFile;

/**
 * Interface Kolaboratortory.
 */
interface UsersQrisRepository extends BaseRepository
{
  // public function activate($id);

  // public function deactivate($id);

  public function batchDestroy(array $ids);

  // public function batchActivate(array $ids);

  // public function batchDeactivate(array $ids);

  public function save(UsersQris $item, array $input, UploadedFile $ktp = null, UploadedFile $selfie = null, UploadedFile $product = null);

  public function destroy(UsersQris $item);
}
