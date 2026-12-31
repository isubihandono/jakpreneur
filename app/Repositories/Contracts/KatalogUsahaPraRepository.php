<?php

namespace App\Repositories\Contracts;

use App\Models\KatalogUsaha;
use App\Models\KatalogUsahaPra;
use Illuminate\Http\UploadedFile;

/**
 * Interface KatalogUsahatory.
 */
interface KatalogUsahaPraRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(KatalogUsahaPra $katalog_usaha_pra, array $input, array $foto_produk = []);

  // public function saveV2(KatalogUsahaPra $katalog_usaha_pra, array $input, array $foto_produk = []);

  public function destroy(KatalogUsahaPra $katalog_usaha_pra);
}
