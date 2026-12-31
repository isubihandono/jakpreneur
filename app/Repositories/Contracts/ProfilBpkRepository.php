<?php

namespace App\Repositories\Contracts;

use App\Models\ProfilAdminBpk;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface ProfilBpkRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(ProfilAdminBpk $admin_pasar_jaya, array $input, UploadedFile $image = null);

  public function destroy(ProfilAdminBpk $admin_pasar_jaya);
}
