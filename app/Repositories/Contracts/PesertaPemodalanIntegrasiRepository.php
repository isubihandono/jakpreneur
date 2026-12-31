<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaPemodalanIntegrasi;

/**
 * Interface LaporanKeuangantory.
 */
interface PesertaPemodalanIntegrasiRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(PesertaPemodalanIntegrasi $pemodalan_usaha, array $input);

  public function destroy(PesertaPemodalanIntegrasi $pemodalan_usaha);

  public function pengajuanProcess($data);

  public function checkNasabah($data);

  public function trackingStatus($data);
}
