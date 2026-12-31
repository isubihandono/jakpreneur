<?php

namespace App\Repositories\Contracts;

use App\Models\KasatpelPengganti;

/**
 * Interface.
 */
interface KasatpelPenggantiRepository extends BaseRepository
{
    public function batchDestroy(array $ids);

    public function save(KasatpelPengganti $plt, array $input);

    public function destroy(KasatpelPengganti $plt);
}
