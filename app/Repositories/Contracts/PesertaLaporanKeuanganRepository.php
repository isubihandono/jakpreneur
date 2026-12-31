<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaLaporanKeuangan;

/**
 * Interface LaporanKeuangantory.
 */
interface PesertaLaporanKeuanganRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(PesertaLaporanKeuangan $laporan_keuangan, array $input);

  public function destroy(PesertaLaporanKeuangan $laporan_keuangan);
}
