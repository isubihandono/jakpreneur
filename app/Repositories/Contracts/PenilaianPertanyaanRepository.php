<?php

namespace App\Repositories\Contracts;

use App\Models\PenilaianPertanyaan;

/**
 * Interface PenilaianPertanyaanRepository.
 */
interface PenilaianPertanyaanRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    public function save(PenilaianPertanyaan $pertanyaan, array $input);

    public function destroy(PenilaianPertanyaan $pertanyaan);
}
