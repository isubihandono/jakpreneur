<?php

namespace App\Repositories\Contracts;

use App\Models\StatusFasilitas;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface StatusFasilitasRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(StatusFasilitas $status_fasilitas, array $input, UploadedFile $image = null);

  public function destroy(StatusFasilitas $status_fasilitas);
}
