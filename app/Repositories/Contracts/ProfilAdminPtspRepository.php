<?php

namespace App\Repositories\Contracts;

use App\Models\ProfilAdminPtsp;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface ProfilAdminPtspRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(ProfilAdminPtsp $admin_ptsp, array $input, UploadedFile $image = null);

  public function destroy(ProfilAdminPtsp $admin_ptsp);
}
