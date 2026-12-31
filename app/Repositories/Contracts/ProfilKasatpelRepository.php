<?php

namespace App\Repositories\Contracts;

use App\Models\ProfilKasatpel;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface ProfilKasatpelRepository extends BaseRepository
{
  public function store(array $input, $need_validate = false);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(ProfilKasatpel $kasatpel, array $input, UploadedFile $image = null);

  public function destroy(ProfilKasatpel $kasatpel);
}
