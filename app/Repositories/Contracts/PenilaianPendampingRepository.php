<?php

namespace App\Repositories\Contracts;

use App\Models\PendampingHistori;
use App\Models\PenilaianPendamping;

/**
 * Interface PenilaianPendampingRepository.
 */
interface PenilaianPendampingRepository extends BaseRepository
{
    public function batchDestroy(array $ids);

    public function getPenilaianPendamping(PendampingHistori $pendampingan);

    public function save(PenilaianPendamping $penilaian, array $input);

    public function destroy(PenilaianPendamping $penilaian);
}
