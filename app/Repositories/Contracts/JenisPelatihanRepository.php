<?php

namespace App\Repositories\Contracts;

use App\Models\JenisPelatihan;

/**
 * Interface JenisPelatihantory.
 */
interface JenisPelatihanRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    public function save(JenisPelatihan $jenis_pelatihan, array $input);

    public function destroy(JenisPelatihan $jenis_pelatihan);    
}
