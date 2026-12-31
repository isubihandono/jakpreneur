<?php

namespace App\Repositories\Contracts;

use App\Models\V2\JenisUsahaSKPDPengampu;
use Illuminate\Http\UploadedFile;

/**
 * Interface JenisUsahatory.
 */
interface JenisUsahaSkpdPengampuRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    /**
     * @param array $input
     *
     * @return mixed|JenisUsahaSKPDPengampu
     */
    public function store(array $input);
    public function save(JenisUsahaSKPDPengampu $jenis_usaha, array $input, UploadedFile $image = null);

    /**
     * @param JenisUsahaSKPDPengampu  $jenis_usaha
     * @param array $input
     *
     * @return mixed|JenisUsahaSKPDPengampu
     */
    public function update(JenisUsahaSKPDPengampu $jenis_usaha, array $input);

    /**
     * @param JenisUsahaSKPDPengampu $jenis_usaha
     *
     * @return mixed
     */
    public function destroy(JenisUsahaSKPDPengampu $jenis_usaha);
}
