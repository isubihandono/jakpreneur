<?php

namespace App\Repositories\Contracts;

use App\Models\DataKurasi;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface DataKurasiRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(DataKurasi $data_kurasi, array $input, UploadedFile $image = null);

  public function destroy(DataKurasi $data_kurasi);
}
