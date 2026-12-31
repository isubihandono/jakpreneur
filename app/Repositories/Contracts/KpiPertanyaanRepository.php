<?php

namespace App\Repositories\Contracts;

use App\Models\KpiPertanyaanDetail;
use App\Models\KpiPertanyaan;

/**
 * Interface PenilaianPertanyaanRepository.
 */
interface KpiPertanyaanRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    public function save(KpiPertanyaan $kpipertanyaan, array $input);

    public function savePertanyaan(KpiPertanyaanDetail $kpipertanyaandetail, array $input);

    public function destroy(KpiPertanyaan $kpipertanyaan);

    public function destroyPertanyaan(KpiPertanyaanDetail $kpipertanyaandetail);


}
