<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaKurasiNonJakpre;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface PesertaKurasiNonJakpreRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(PesertaKurasiNonJakpre $pesertakurasinonjakpre, array $input, UploadedFile $image = null);

  public function destroy(PesertaKurasiNonJakpre $pesertakurasinonjakpre);
}
