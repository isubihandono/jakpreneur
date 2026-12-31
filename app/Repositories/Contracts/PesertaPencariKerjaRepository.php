<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaPencariKerja;

/**
 * Interface PesertaPraPktRepository.
 */
interface PesertaPencariKerjaRepository extends BaseRepository
{
    public function save(PesertaPencariKerja $peserta, array $input);

    public function destroy(PesertaPencariKerja $peserta);

    public function batchUp(array $ids);

    public function batchDown(array $ids);

}
