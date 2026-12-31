<?php

namespace App\Repositories\Contracts;

use App\Models\AktifitasTahapan;

/**
 * Interface AktifitasTahapantory.
 */
interface AktifitasTahapanRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function nextUrutan();

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(AktifitasTahapan $aktifitas_tahapan, array $input);

  public function destroy(AktifitasTahapan $aktifitas_tahapan);
}
