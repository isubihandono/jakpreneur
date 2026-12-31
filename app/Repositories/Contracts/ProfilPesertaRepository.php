<?php

namespace App\Repositories\Contracts;

use App\Models\ProfilPeserta;
use Illuminate\Http\UploadedFile;
use App\Models\PesertaKelompokSasaran;


/**
 * Interface TagRepository.
 */
interface ProfilPesertaRepository extends BaseRepository
{
  public function store(array $input, $need_validate = false);

  public function activate($id);

  public function deactivate($id);

  public function batchDestroy(array $ids);

  public function batchActivate(array $ids);

  public function batchDeactivate(array $ids);

  public function save(ProfilPeserta $peserta, array $input, UploadedFile $image = null);

  public function setPendamping(PesertaKelompokSasaran $pks, array $input);

  public function destroy(ProfilPeserta $peserta);
}
