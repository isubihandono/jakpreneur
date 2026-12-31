<?php

namespace App\Repositories\Contracts;

// use App\Models\Kpi;

use App\Models\KpiPenilaian;
use App\Models\KpiPenilaianDetail;
use App\Models\KpiPertanyaanDetail;
use Illuminate\Http\Request;

/**
 * Interface PenilaianPertanyaanRepository.
 */
interface KpiRepository extends BaseRepository
{
    // public function batchQuery(array $ids);

    public function save(Request $request);

    public function saveTarget(Request $request);

    public function addRealisasi(Request $request);

    // public function addValidasi($kpirealisasi, Request $request);

    public function update(Request $request);

    public function destroy(KpiPenilaian $penilaian);
}
