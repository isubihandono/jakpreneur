<?php

namespace App\Repositories\Contracts;

use App\Models\PelatihanAngkatan;

/**
 * Interface PelatihanAngkatanRepository.
 */
interface PelatihanAngkatanRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchAdd(PelatihanAngkatan $pelatihan_angkatan, array $ids);
    
    public function batchRemove(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    public function save(PelatihanAngkatan $pelatihan_angkatan, array $input);
    
    public function add(PelatihanAngkatan $pelatihan_angkatan, array $input);

    public function destroy(PelatihanAngkatan $pelatihan_angkatan);    
}
