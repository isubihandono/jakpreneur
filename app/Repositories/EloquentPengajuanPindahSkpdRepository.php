<?php

namespace App\Repositories;

use DB, Gate;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\PengajuanPindahSkpd;
use App\Repositories\Contracts\PengajuanPindahSkpdRepository;

/**
 * Class EloquentPengajuanPindahSkpdRepository.
 */
class EloquentPengajuanPindahSkpdRepository extends EloquentBaseRepository implements PengajuanPindahSkpdRepository
{
  /**
   * EloquentPengajuanPindahSkpdRepository constructor.
   *
   * @param PengajuanPindahSkpd
   */
  public function __construct(PengajuanPindahSkpd $item)
  {
    parent::__construct($item);
  }

  public function save(PengajuanPindahSkpd $item, array $input, UploadedFile $files = null)
  {
    // dd($input)
    if ($item->exists) {
      if (!Gate::check('Pengajuan Pindah Skpd')) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }
    }

    DB::transaction(function () use ($item, $input, $files) {
      if (!$item->save()) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }

      $file = $item->getMedia('pengajuan_pindah_skpd')->first();

      // Delete current files if replaced or delete asking
      if ($file && ($files)) {
      // if ($file && ($files || !$input['has_logo_image'])) {
        $file->delete();
      }

      if ($files) {
        $item->addMedia($files)
          ->toMediaCollection('pengajuan_pindah_skpd');
      }

      return true;
    });

    return true;
  }
}
