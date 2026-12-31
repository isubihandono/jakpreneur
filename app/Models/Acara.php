<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Acara extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'acara';
  protected $appends = [
    'has_logo_image',
    'logo',
    'image',
    'original_image',
    'logo_image_path',
    'thumbnail_image_path',
    'can_edit',
    'can_delete',
  ];

  protected $fillable = [
    'nama_acara',
    'deskripsi_acara',
    'nama_penyelenggara',
    'jadwal_pelaksanaan_mulai',
    'jadwal_pelaksanaan_selesai',
    'lokasi',
    'penanggung_jawab',
    'no_hp_penanggung_jawab',
    'status_terlaksana',
    'active'
  ];

  protected $casts = [
    'active' => 'boolean',
    'status_terlaksana' => 'boolean',
  ];

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getHasLogoImageAttribute()
  {
    /* @var Media $media */
    return (bool) $this->getMedia('acara')->first();
  }

  public function getLogoImagePathAttribute()
  {
    /** @var Media $media */
    if ($media = $this->getMedia('acara')->first()) {
      // return $media->getUrl();
      // return str_replace(config('app.url'), '', $media->getUrl());
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('small', $this->logo_image_path);
  }

  public function getImageAttribute()
  {
    return image_template_url('large', $this->logo_image_path);
  }

  public function getOriginalImageAttribute()
  {
    return image_template_url('original', $this->logo_image_path);
  }

  public function getLogoAttribute()
  {
    return image_template_url('original', $this->logo_image_path);
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }


  public function toSearchableArray()
  {
    return [
      'id' => $this->id,
      'nama_acara' => $this->nama_acara,
      'status_terlaksana' => $this->status_terlaksana,
      'active' => $this->active,
    ];
  }

  public function toArray()
  {
    $attributes = parent::toArray();
    return $attributes;
  }
}
