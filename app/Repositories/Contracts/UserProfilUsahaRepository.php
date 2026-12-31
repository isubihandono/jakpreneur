<?php

namespace App\Repositories\Contracts;

use App\Models\V2\ProfilUsaha;

/**
 * Interface TagRepository.
 */
interface UserProfilUsahaRepository extends BaseRepository
{
  public function store(array $input);

  public function activate($id);

  public function deactivate($id);

  public function save(ProfilUsaha $profilUsaha, array $input);

  public function destroy(ProfilUsaha $profilUsaha);

  public function verify(ProfilUsaha $katalog_usaha);

}
