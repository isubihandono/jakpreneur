<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaPraProfilUsaha;

/**
 * Interface TagRepository.
 */
interface PesertaPraProfilUsahaRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function save(PesertaPraProfilUsaha $profilUsahaPra, array $input);

  public function destroy(PesertaPraProfilUsaha $profilUsahaPra);
}
