<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaProfilUsaha;

/**
 * Interface TagRepository.
 */
interface PesertaProfilUsahaRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function save(PesertaProfilUsaha $profilUsaha, array $input);

  public function destroy(PesertaProfilUsaha $profilUsaha);
}
