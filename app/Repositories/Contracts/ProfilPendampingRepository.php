<?php

namespace App\Repositories\Contracts;

use App\Models\ProfilPendamping;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface ProfilPendampingRepository extends BaseRepository
{
  public function store(array $input, $need_validate = false);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(ProfilPendamping $pendamping, array $input, UploadedFile $image = null);

  public function saveProfil(ProfilPendamping $pendamping, array $input, UploadedFile $image = null);

  public function destroy(ProfilPendamping $pendamping);

  public function statistik(ProfilPendamping $pendamping);
}
