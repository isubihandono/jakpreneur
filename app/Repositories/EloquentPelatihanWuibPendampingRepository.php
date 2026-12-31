<?php

namespace App\Repositories;

use DB, Gate;
use Illuminate\Http\UploadedFile;
use App\Models\PelatihanWUIB;
use App\Repositories\Contracts\PelatihanWuibPendampingRepository;
use App\Models\PelatihanWuibAngkatan;

/**
 * Class EloquentPesertaPemodalanRepository.
 */
class EloquentPelatihanWuibPendampingRepository extends EloquentBaseRepository implements PelatihanWuibPendampingRepository
{

  public function __construct(PelatihanWUIB $wuib)
  {
    parent::__construct($wuib);
  }
  public function save(PelatihanWuibAngkatan $wuib, array $input)
  {

    $result = DB::transaction(function () use ($wuib, $input) {

      if (!$wuib->save($input)) {
        throw new GeneralException('Simpan Pelatihan Wuib GAGAL!');

      }



      return $wuib;
    });

    return $result;
  }


}