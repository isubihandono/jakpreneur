<?php

namespace App\Repositories\Contracts;

use App\Models\ProfilAdminPasarJaya;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface ProfilAdminPasarJayaRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(ProfilAdminPasarJaya $admin_pasar_jaya, array $input, UploadedFile $image = null);

  public function destroy(ProfilAdminPasarJaya $admin_pasar_jaya);
}
