<?php

namespace App\Repositories\Contracts;

use App\Models\PelatihanWUIB;
use App\Models\PelatihanWuibAngkatan;
use Illuminate\Http\UploadedFile;

/**
 * Interface TagRepository.
 */
interface PelatihanWuibPendampingRepository extends BaseRepository
{
  // public function activate($id);

  // public function deactivate($id);

  // public function batchDestroy(array $ids);

  // public function batchActivate(array $ids);

  // public function batchDeactivate(array $ids);

  public function save(PelatihanWuibAngkatan $wuib, array $input);

  // public function update(Events $event, array $input, UploadedFile $file = null, UploadedFile $image_banner = null);

  // public function updateIndikator(Events $event, array $input);

  // public function validasiEvent(Events $indikator, $input);

  // public function destroy(Events $event);

}