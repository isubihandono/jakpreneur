<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Kolaborator extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'cms_kolaborator';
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
    'url',
    'title',
    'description',
    'active',
  ];

  // protected $with = [
  //   'media',
  // ];

  protected $casts = [
    'active' => 'boolean',
  ];

  public const CACHE_TAG = 'kolaborator';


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
    return (bool)$this->getMedia('kolaborator logo')->first();
  }

  public function getLogoImagePathAttribute()
  {
    /** @var Media $media */
    if ($media = $this->getMedia('kolaborator logo')->first()) {
      // return $media->getUrl();
      // return str_replace(config('app.url'), '', $media->getUrl());
      return str_replace(storage_path().'/app', '', $media->getPath());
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
      'title' => $this->title,
      'description' => $this->description,
      'active' => $this->active,
    ];
  }

  public function toArray()
  {
    $attributes = parent::toArray();
    return $attributes;
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });
  }
}
