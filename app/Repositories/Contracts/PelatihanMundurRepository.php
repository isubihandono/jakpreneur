<?php

namespace App\Repositories\Contracts;

use App\Models\PelatihanMundur;

/**
 * Interface PelatihanRepository.
 */
interface PelatihanMundurRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    public function save(PelatihanMundur $pelatihan_mundur, array $input);

    public function destroy(PelatihanMundur $pelatihan_mundur);

}
