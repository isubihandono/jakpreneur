<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class GeneralReferensi extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'ref_general';
  protected $fillable = [
    'nama',
    'jenis_referensi',
    'active',
    'description',
    'code'
  ];

  protected $appends = [
    'can_edit',
    'can_delete',
  ];

  protected $casts = [
    'active' => 'boolean',
    'jenis_referensi' => 'integer',
  ];

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Referensi');
  }

}
