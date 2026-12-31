<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class RefBank extends Model
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'ref_bank';
    //
}
