<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaDokumen;
use Illuminate\Http\UploadedFile;

/**
 * Interface PesertaDokumentory.
 */
interface PesertaDokumenRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(PesertaDokumen $peserta_dok, array $input, UploadedFile $file = null);

  public function destroy(PesertaDokumen $peserta_dok);
}
