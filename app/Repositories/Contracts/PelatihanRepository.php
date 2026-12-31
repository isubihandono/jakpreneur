<?php

namespace App\Repositories\Contracts;

use App\Models\Pelatihan;
use Illuminate\Http\UploadedFile;
/**
 * Interface PelatihanRepository.
 */
interface PelatihanRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    // public function save(Pelatihan $pelatihan, array $input);
    public function save(Pelatihan $pelatihan, array $input, UploadedFile $file = null, UploadedFile $image_banner = null);


    public function destroy(Pelatihan $pelatihan);
}
