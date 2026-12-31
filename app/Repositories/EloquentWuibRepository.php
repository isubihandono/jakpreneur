<?php

namespace App\Repositories;

use DB, Gate;
use Illuminate\Http\UploadedFile;
use App\Repositories\Contracts\WuibRepository;
use App\Models\PelatihanWUIB;
use App\Models\bantuanUsaha;
use App\Models\barang;

/**
 * Class EloquentPesertaPemodalanRepository.
 */
class EloquentWuibRepository extends EloquentBaseRepository implements WuibRepository
{

  public function __construct(PelatihanWUIB $wuib)
  {
    parent::__construct($wuib);
  }
  public function save(PelatihanWUIB $wuib, array $input, UploadedFile $file = null, UploadedFile $image_banner = null)
  {

    $result = DB::transaction(function () use ($wuib, $input, $file, $image_banner) {

      if (!$wuib->save()) {
        throw new GeneralException('Simpan Pelatihan Wuib GAGAL!');

      }


      /** @var Media $currentDok */
      $currentDok = $wuib->getMedia('banner wuib')->first();

      // Delete current file if replaced or delete asking
      if ($currentDok && $file) {
        $currentDok->delete();
      }

      if ($file) {
        $wuib->addMedia($file)
          ->toMediaCollection('banner wuib');
      }

      $banner_image = $wuib->getMedia('banner wuib')->first();

      // Delete current image if replaced or delete asking
      if ($banner_image && ($image_banner || !$input['has_image_banner'])) {
        $banner_image->delete();
      }

      if ($image_banner) {
        $wuib->addMedia($image_banner)
          ->toMediaCollection('banner wuib');
      }

      return $wuib;
    });

    return $result;
  }


}