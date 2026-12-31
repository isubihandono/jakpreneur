<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class InkubasiUsaha extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'ref_inkubasi_usaha';
  protected $appends = [
    'can_edit',
    'can_delete',
  ];

  protected $fillable = [
    'nama',
    'tanggal_mulai',
    'tanggal_selesai',
    'penyelenggara',
    'lokasi',
    'keterangan',
    'active',
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getHasImageAttribute()
  {
    return (bool) $this->getMedia('inkubasi_usaha')->first();
  }

  public function getImagePathAttribute()
  {
    if ($media = $this->getMedia('inkubasi_usaha')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder-portrait.png';
  }

  public function getImageAttribute()
  {
    return image_template_url('large', $this->image_path);
  }

  public function getOriginalImageAttribute()
  {
    return image_template_url('original', $this->image_path);
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }
}
