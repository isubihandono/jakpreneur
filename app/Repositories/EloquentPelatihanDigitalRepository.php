<?php

namespace App\Repositories;

use DB, Gate;
use Illuminate\Http\UploadedFile;
use App\Repositories\Contracts\PelatihanDigitalRepository;
use App\Models\PelatihanDigital;
use App\Models\bantuanUsaha;
use App\Models\barang;
use App\Exceptions\GeneralException;

/**
 * Class EloquentPesertaPemodalanRepository.
 */
class EloquentPelatihanDigitalRepository extends EloquentBaseRepository implements PelatihanDigitalRepository
{

  public function __construct(PelatihanDigital $pelatihanDigital)
  {
    parent::__construct($pelatihanDigital);
  }
  public function save(PelatihanDigital $pelatihanDigital, array $input, UploadedFile $file = null, UploadedFile $image_banner = null)
  {

    $result = DB::transaction(function () use ($pelatihanDigital, $input, $file, $image_banner) {

      if (!$pelatihanDigital->save()) {
        throw new GeneralException('Simpan Pelatihan Digital GAGAL!');

      }


      /** @var Media $currentDok */
      $currentDok = $pelatihanDigital->getMedia('banner wuib')->first();

      // Delete current file if replaced or delete asking
      if ($currentDok && $file) {
        $currentDok->delete();
      }

      if ($file) {
        $pelatihanDigital->addMedia($file)
          ->toMediaCollection('banner wuib');
      }

      $banner_image = $pelatihanDigital->getMedia('banner wuib')->first();

      // Delete current image if replaced or delete asking
      if ($banner_image && ($image_banner || !$input['has_image_banner'])) {
        $banner_image->delete();
      }

      if ($image_banner) {
        $pelatihanDigital->addMedia($image_banner)
          ->toMediaCollection('banner wuib');
      }

      return $pelatihanDigital;
    });

    return $result;
  }


}
