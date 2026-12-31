<?php

namespace App\Repositories\Contracts;

use App\Models\KatalogUsaha;
use Illuminate\Http\UploadedFile;

/**
 * Interface KatalogUsahatory.
 */
interface KatalogUsahaRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(KatalogUsaha $katalog_usaha, array $input, array $gambar_produk = [], UploadedFile $kartu_nama = null);

  public function saveV2(KatalogUsaha $katalog_usaha, array $input, array $foto_produk = []);

  public function destroy(KatalogUsaha $katalog_usaha);

  public function verify(KatalogUsaha $katalog_usaha);
}
