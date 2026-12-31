<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaPemasaran;
use Illuminate\Http\UploadedFile;

/**
 * Interface PesertaPemasarantory.
 */
interface PesertaPemasaranRepository extends BaseRepository
{
  public function destroy(PesertaPemasaran $pemasaran);

  public function batchDestroy(array $ids);

  public function save(PesertaPemasaran $pemasaran, array $input, array $foto = []);
}
