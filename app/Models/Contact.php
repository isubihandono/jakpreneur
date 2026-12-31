<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
  use HasHashSlug;

  protected $fillable = [
    'nrk',
    'nama',
    'ponsel',
    'kode_skpd',
    'created_by',
    'active',
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

  protected $appends = [
    'can_edit',
    'can_delete',
  ];

  public const CACHE_TAG = 'kontak';

  public function skpd()
  {
    return $this->hasOne('App\Models\Skpd', 'kode', 'kode_skpd');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

}
