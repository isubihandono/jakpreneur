<?php

namespace App\Repositories\Contracts;

use App\Models\PelatihanDigital;
use Illuminate\Http\UploadedFile;

/**
 * Interface TagRepository.
 */
interface PelatihanDigitalRepository extends BaseRepository
{
  // public function activate($id);

  // public function deactivate($id);

  // public function batchDestroy(array $ids);

  // public function batchActivate(array $ids);

  // public function batchDeactivate(array $ids);

  public function save(PelatihanDigital $digital, array $input, UploadedFile $file = null, UploadedFile $image_banner = null);

  // public function update(Events $event, array $input, UploadedFile $file = null, UploadedFile $image_banner = null);

  // public function updateIndikator(Events $event, array $input);

  // public function validasiEvent(Events $indikator, $input);

  // public function destroy(Events $event);

}
