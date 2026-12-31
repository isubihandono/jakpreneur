<?php

namespace App\Repositories\Contracts;

use App\Models\PenerimaBantuan;
use Illuminate\Http\UploadedFile;


/**
 * Interface TagRepository.
 */
interface PenerimaBantuanRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(PenerimaBantuan $penerima_bantuan, array $input, UploadedFile $image = null);

  public function destroy(PenerimaBantuan $penerima_bantuan);
}
