<?php

namespace App\Repositories\Contracts;

use App\Models\KelompokSasaran;

/**
 * Interface KelompokSasarantory.
 */
interface KelompokSasaranRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    public function save(KelompokSasaran $kelompok_sasaran, array $input);

    public function destroy(KelompokSasaran $kelompok_sasaran);    
}
