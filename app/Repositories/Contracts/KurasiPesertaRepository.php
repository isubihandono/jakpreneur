<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaKurasi;

/**
 * Interface TagRepository.
 */
interface KurasiPesertaRepository extends BaseRepository
{
  public function save(PesertaKurasi $peserta, array $input);

  public function update(PesertaKurasi $peserta, array $input);
}
