<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaPemodalan;

/**
 * Interface LaporanKeuangantory.
 */
interface PesertaPemodalanRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(PesertaPemodalan $pemodalan_usaha, array $input);

  public function destroy(PesertaPemodalan $pemodalan_usaha);

  public function pengajuanProcess($data);

  public function checkNasabah($data);
}
