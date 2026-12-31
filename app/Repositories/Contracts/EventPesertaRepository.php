<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaEvent;
use Illuminate\Http\UploadedFile;

/**
 * Interface TagRepository.
 */
interface EventPesertaRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function savePKT(PesertaEvent $event_peserta, array $input);

  // public function saveNonPKT(PesertaEvent $event_peserta, array $input);

  public function updatePKT(PesertaEvent $event_peserta, array $input);

  // public function updateNonPKT(PesertaEvent $event_peserta, array $input);

  public function destroy(PesertaEvent $event_peserta);

  public function validasi(PesertaEvent $event_peserta, $request);
}
