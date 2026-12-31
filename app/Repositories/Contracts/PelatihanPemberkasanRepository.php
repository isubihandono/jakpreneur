<?php

namespace App\Repositories\Contracts;

use App\Models\Pelatihan;
use Illuminate\Http\UploadedFile;
use App\Models\PelatihanPemberkasan;

/**
 * Interface PelatihanPemberkasantory.
 */
interface PelatihanPemberkasanRepository extends BaseRepository
{
  public function batchDestroy(array $ids);

  public function save(PelatihanPemberkasan $pelatihan_pemberkasan, array $input, UploadedFile $file = null);

  public function destroy(PelatihanPemberkasan $pelatihan_pemberkasan);

  public function antrianNaikPendaftaran(Pelatihan $pelatihan);

}
