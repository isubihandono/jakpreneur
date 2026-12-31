<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Berita;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\BeritaRepository;

/**
 * Class EloquentBeritaRepository.
 */
class EloquentBeritaRepository extends EloquentBaseRepository implements BeritaRepository
{
  public function __construct(Berita $berita)
  {
    parent::__construct($berita);
  }

  public function activate($id)
  {
    $berita = $this->model->find($id);
    return $berita ? $berita->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $berita = $this->model->find($id);
    return $berita ? $berita->update(['active', false]) : null;
  }

  public function save(Berita $berita, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($berita, $input, $image) {
      if (!$berita->save()) {
        throw new GeneralException('Simpan berita gagal');
      }

      $currentImage = $berita->getMedia('berita_image')->first();

      // Delete current image if replaced or delete asking
      if ($currentImage && ($image || !$input['has_image'])) {
        $currentImage->delete();
      }

      if ($image) {
        $berita->addMedia($image)
          ->toMediaCollection('berita_image');
      }

      return true;
    });

    return true;
  }

  public function destroy(Berita $berita)
  {
    if (!$berita->delete()) {
      throw new GeneralException('Error hapus banner');
    }

    return true;
  }

}
