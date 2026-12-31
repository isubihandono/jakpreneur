<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class RefPertanyaanUmkmHijau extends Model
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'ref_pertanyaan_umkmhijau';
    //
}
