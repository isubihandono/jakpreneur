<?php

namespace App\Repositories\Contracts;

use App\Models\ProfilAdminBankDki;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface ProfilAdminBankDkiRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(ProfilAdminBankDki $admin_bank_dki, array $input, UploadedFile $image = null);

  public function destroy(ProfilAdminBankDki $admin_bank_dki);
}
