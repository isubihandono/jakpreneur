<?php

namespace App\Repositories\Contracts;

use App\Models\PelatihanDokumen;

/**
 * Interface PelatihanDokumenRepository.
 */
interface PelatihanDokumenRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    public function save(PelatihanDokumen $pelatihan_dokumen, array $input);

    public function destroy(PelatihanDokumen $pelatihan_dokumen);    
}
