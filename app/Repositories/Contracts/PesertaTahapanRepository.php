<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaTahapan;

/**
 * Interface PesertaTahapanRepository.
 */
interface PesertaTahapanRepository extends BaseRepository
{
    public function activate($id);
    public function deactivate($id);

    public function batchDestroy(array $ids);
    
    public function batchVerify(array $ids);
    public function batchUnverify(array $ids);

    public function batchActivate(array $ids);
    public function batchDeactivate(array $ids);

    public function save(PesertaTahapan $peserta_tahapan, array $input);
    public function naikTahapan(PesertaTahapan $peserta_tahapan);

    public function inputTahapan($urutan, $peserta_id, $pks_id);
    public function removeTahapan($urutan, $peserta_id, $pks_id);

    public function destroy(PesertaTahapan $peserta_tahapan);    
    public function realisasi(PesertaTahapan $peserta_tahapan);
}
