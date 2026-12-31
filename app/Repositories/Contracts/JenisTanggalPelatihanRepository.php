<?php

namespace App\Repositories\Contracts;

use App\Models\JenisTanggalPelatihan;

/**
 * Interface JenisTanggalPelatihanRepository.
 */
interface JenisTanggalPelatihanRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchAdd(JenisTanggalPelatihan $pelatihan_angkatan, array $ids);
    
    public function batchRemove(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    public function save(JenisTanggalPelatihan $pelatihan_angkatan, array $input);
    
    public function add(JenisTanggalPelatihan $pelatihan_angkatan, array $input);

    public function destroy(JenisTanggalPelatihan $pelatihan_angkatan);    
}
