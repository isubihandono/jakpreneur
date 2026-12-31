<?php

namespace App\Repositories\Contracts;

use App\Models\ProfilKurator;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface ProfilKuratorRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(ProfilKurator $kurator, array $input, UploadedFile $image = null);

  public function destroy(ProfilKurator $kurator);
}
