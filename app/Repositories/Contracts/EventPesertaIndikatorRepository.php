<?php

namespace App\Repositories\Contracts;

use App\Models\EventPesertaIndikator;
use Illuminate\Http\UploadedFile;

/**
 * Interface TagRepository.
 */
interface EventPesertaIndikatorRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(EventPesertaIndikator $indikator, array $input);

  public function update(EventPesertaIndikator $indikator, array $input);

  public function validasi(EventPesertaIndikator $indikator, $status);

  public function destroy(EventPesertaIndikator $indikator);

}
