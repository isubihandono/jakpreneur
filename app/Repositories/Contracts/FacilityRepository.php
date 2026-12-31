<?php

namespace App\Repositories\Contracts;
use App\Models\Facility;
use App\Models\refPertanyaanFasilitas;
use Illuminate\Http\UploadedFile;

/**
 * Interface Slidertory.
 */
interface FacilityRepository extends BaseRepository
{
  public function save(Facility $Facility, array $input, UploadedFile $file = null, UploadedFile $image_fasilitasi = null);
  // public function saveRefPertanyaan(refPertanyaanFasilitas $refPertanyaanFasilitas, array $input);

}
