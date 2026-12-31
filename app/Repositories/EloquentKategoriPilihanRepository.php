<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\KategoriPilihan;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\JenisUsaha;
use App\Repositories\Contracts\KategoriPilihanRepository;
use Illuminate\Support\Facades\File;

/**
 * Class EloquentKategoriPilihanRepository.
 */
class EloquentKategoriPilihanRepository extends EloquentBaseRepository implements KategoriPilihanRepository
{
  public function __construct(KategoriPilihan $kategori)
  {
    parent::__construct($kategori);
  }

  public function activate($id)
  {
    $kategori = $this->model->find($id);
    return $kategori ? $kategori->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $kategori = $this->model->find($id);
    return $kategori ? $kategori->update(['active', false]) : null;
  }

  public function nextUrutan()
  {
    $current = $this->query()->max('urutan');
    return $current + 1;
  }

  public function save(KategoriPilihan $kategori, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($kategori, $input, $image) {
      if (!$kategori->save()) {
        throw new GeneralException('Simpan kategori gagal');
      }

      $jenis_usaha = JenisUsaha::find($input['jenis_usaha_id']);
      $currentCategoryImage = $jenis_usaha->getMedia('jenis_usaha_icon')->first();

      // Delete current image if replaced or delete asking
      if ($currentCategoryImage && ($image || !$input['has_image'])) {
        if (File::exists($currentCategoryImage->getPath())) unlink($currentCategoryImage->getPath());
        $currentCategoryImage->delete();
      }

      if ($image) {
        $jenis_usaha->addMedia($image)
          ->toMediaCollection('jenis_usaha_icon');
      }

      return true;
    });

    return true;
  }

  public function destroy(KategoriPilihan $kategori)
  {
    if (!$kategori->delete()) {
      throw new GeneralException('Error hapus kategori');
    }

    return true;
  }

}
