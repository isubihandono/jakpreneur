<?php

namespace App\Repositories;

use Gate, DB;
use App\Exceptions\GeneralException;
use Illuminate\Http\UploadedFile;
use Spatie\MediaLibrary\Models\Media;
use App\Repositories\Contracts\FacilityRepository;
use App\Models\Facility;
use App\Models\refPertanyaanFasilitas;

class EloquentFacilityRepository extends EloquentBaseRepository implements FacilityRepository

{
   /**
   * EloquentEventsRepository constructor.
   *
   * @param Facility
   * @param refPertanyaanFasilitas
   *
   */
  public function __construct(Facility $facility, refPertanyaanFasilitas $refPertanyaanFasilitas)
  {
    parent::__construct($facility);
  }

  public function save(Facility $facility,  array $input, UploadedFile $file = null, UploadedFile $image_fasilitasi = null)
  {
    $result = DB::transaction(function () use ($facility, $input, $file, $image_fasilitasi) {
      if (!$facility->save()) {
        throw new GeneralException('Simpan Pengumuman GAGAL!');
      }

      /** @var Media $currentDok */
      $currentDok = $facility->getMedia('undangan fasilitas')->first();

      // Delete current file if replaced or delete asking
      if ($currentDok && $file) {
        $currentDok->delete();
      }

      if ($file) {
        $facility->addMedia($file)
          ->toMediaCollection('undangan fasilitas');
      }

      $banner_fasilitas = $facility->getMedia('banner fasilitasi')->first();

      // Delete current image if replaced or delete asking
      if ($banner_fasilitas && ($image_fasilitasi || !$input['has_image_fasilitas'])) {
        $banner_fasilitas->delete();
      }

      if ($image_fasilitasi) {
        $facility->addMedia($image_fasilitasi)
          ->toMediaCollection('banner fasilitasi');
      }

      return $facility;
    });

    return $result;
  }

  // public function saveRefPertanyaan($refPertanyaanFasilitas, $all)
  // {
  //   // dd($refPertanyaanFasilitas);
  //   $result = DB::transaction(function () use ($refPertanyaanFasilitas, $all) {
  //     if (!$refPertanyaanFasilitas->save($all)) {
  //       throw new GeneralException('Simpan Pengumuman GAGAL!');
  //     }
  //     return $refPertanyaanFasilitas;
  //   });
  //   return $result;
  // }
}
