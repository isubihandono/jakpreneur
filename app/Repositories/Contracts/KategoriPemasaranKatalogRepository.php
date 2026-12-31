<?php

namespace App\Repositories\Contracts;

use App\Models\GeneralReferensi;
use Illuminate\Http\UploadedFile;


interface KategoriPemasaranKatalogRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(GeneralReferensi $item, array $input);

  public function destroy(GeneralReferensi $item);
}
