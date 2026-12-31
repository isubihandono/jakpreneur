<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class SliderPelatihan extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'slider_pelatihan';
  protected $appends = [
    'has_slide_image',
    'has_slide_image_mobile',
    'has_url',
    'image',
    'image_mobile',
    'original_image',
    'original_image_mobile',
    'slide_image_path',
    'thumbnail_image_path',
    'thumbnail_image_mobile_path',
    'can_edit',
    'can_delete',
  ];

  protected $fillable = [
    'id_cms_pelatihan',
    'url',
    'title',
    'description',
    'active',
    'id_cms_pelatihan',
  ];

  // protected $with = [
  //   'media',
  // ];

  protected $casts = [
    'active' => 'boolean',
  ];

  public const CACHE_TAG = 'slider-pelatihan';

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getHasUrlAttribute()
  {
    return !empty(trim($this->url));
  }

  public function getHasSlideImageAttribute()
  {
        /* @var Media $media */
    return (bool)$this->getMedia('slide pelatihan')->first();
  }

  public function getHasSlideImageMobileAttribute()
  {
    return (bool)$this->getMedia('slide pelatihan')->first();
  }

  public function getSlideImagePathAttribute()
  {
    /** @var Media $media */
    if ($media = $this->getMedia('slide pelatihan')->first()) {
      // return $media->getUrl();
      // return str_replace(config('app.url'), '', $media->getUrl());
      return str_replace(storage_path().'/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getSlideImageMobilePathAttribute()
  {
    /** @var Media $media */
    if ($media = $this->getMedia('slide pelatihan mobile')->first()) {
      // return $media->getUrl();
      // return str_replace(config('app.url'), '', $media->getUrl());
      return str_replace(storage_path().'/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('medium', $this->slide_image_path);
  }

  public function getThumbnailImageMobilePathAttribute()
  {
    return image_template_url('medium', $this->slide_image_mobile_path);
  }

  public function getImageAttribute()
  {
    return image_template_url('slide', $this->slide_image_path);
  }

  public function getImageMobileAttribute()
  {
    return image_template_url('slide', $this->slide_image_mobile_path);
  }

  public function getOriginalImageAttribute()
  {
    return image_template_url('original', $this->slide_image_path);
  }

  public function getOriginalImageMobileAttribute()
  {
    return image_template_url('original', $this->slide_image_mobile_path);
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
