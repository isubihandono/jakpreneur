<?php

namespace App\Repositories\Contracts;

use App\Models\PengajuanPindahSkpd;
use Illuminate\Http\UploadedFile;

/**
 * Interface Acara.
 */
interface PengajuanPindahSkpdRepository extends BaseRepository
{
  public function save(PengajuanPindahSkpd $item, array $input, UploadedFile $image = null);
}
