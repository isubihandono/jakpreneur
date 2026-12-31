<?php

namespace App\Repositories\Contracts;

use App\Models\RekrutmenPendaftar;

/**
 * Interface RekrutmenPendaftarRepository.
 */
interface RekrutmenPendaftarRepository extends BaseRepository
{
  public function passed(RekrutmenPendaftar $record);  //lulus

  public function failed(RekrutmenPendaftar $record);  //gagal

  public function lulusToggle(RekrutmenPendaftar $record);

  public function save(RekrutmenPendaftar $record, array $input);

  public function destroy(RekrutmenPendaftar $record);
}
