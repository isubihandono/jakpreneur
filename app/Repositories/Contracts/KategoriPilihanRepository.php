<?php

namespace App\Repositories\Contracts;

use App\Models\KategoriPilihan;
use Illuminate\Http\UploadedFile;

/**
 * Interface KategoriPilihanRepository.
 */
interface KategoriPilihanRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function nextUrutan();

  public function save(KategoriPilihan $kategori, array $input, UploadedFile $image = null);

  public function destroy(KategoriPilihan $kategori);
}
