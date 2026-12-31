<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class RefPemodalan extends Model
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'ref_jenis_pemodalan';
  protected $fillable = [
    'nama_bank',
    'nama_komersil',
  ];

}
