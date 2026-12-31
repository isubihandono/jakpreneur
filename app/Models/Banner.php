<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Banner extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'ref_banners';
  protected $appends = [
    'has_banner_image',
    'image',
    'original_image',
    'banner_image_path',
    'thumbnail_image_path',
    // 'ditampilkan',
    'can_edit',
    'can_delete',
  ];

  protected $fillable = [
    'title',
    'type',
    'description',
    'show_start',
    'show_end',
    'active',
  ];

  protected $with = [
    'media',
  ];

  protected $dates = [
    'show_start',
    'show_end'
  ];

  protected $casts = [
    'active' => 'boolean',
    'has_image' => 'boolean',
  ];

  public const CACHE_TAG = 'banner';


  public function getCanEditAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function type()
  {
    return $this->hasOne('App\Models\GeneralReferensi', 'id', 'type')->where('jenis_referensi', 3);
  }

  public function getHasBannerImageAttribute()
  {
    return (bool)$this->getMedia('banner_image')->first();
  }

  public function getBannerImagePathAttribute()
  {
    if ($media = $this->getMedia('banner_image')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('medium', $this->banner_image_path);
  }

  public function getImageAttribute()
  {
    return image_template_url('banner', $this->banner_image_path);
  }

  public function getOriginalImageAttribute()
  {
    return image_template_url('original', $this->banner_image_path);
  }

  // public function getDitampilkanAttribute()
  // {
  //   $now = \Carbon\Carbon::now();
  //   return $this->show_end->lte($now) ? false : true;
  // }

  public function scopewhereAfterNow($query)
  {
    return $query->whereDate('show_end', '>', \Carbon\Carbon::now()->format('Y-m-d'));

  }
  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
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
