<?php

namespace App\Repositories\Contracts;

use App\Models\KegiatanSikd;

/**
 * Interface KegiatanSikdtory.
 */
interface KegiatanSikdRepository extends BaseRepository
{
    public function batchDestroy(array $ids);

    public function save(KegiatanSikd $kegiatan_sikd, array $input);

    public function destroy(KegiatanSikd $kegiatan_sikd);    
}
