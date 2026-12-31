<?php

namespace App\Repositories\Contracts;

use App\Models\JenisUsaha;
use Illuminate\Http\UploadedFile;

/**
 * Interface JenisUsahatory.
 */
interface JenisUsahaRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    /**
     * @param array $input
     *
     * @return mixed|JenisUsaha
     */
    public function store(array $input);
    public function save(JenisUsaha $jenis_usaha, array $input, UploadedFile $image = null);

    /**
     * @param JenisUsaha  $jenis_usaha
     * @param array $input
     *
     * @return mixed|JenisUsaha
     */
    public function update(JenisUsaha $jenis_usaha, array $input);

    /**
     * @param JenisUsaha $jenis_usaha
     *
     * @return mixed
     */
    public function destroy(JenisUsaha $jenis_usaha);
}
