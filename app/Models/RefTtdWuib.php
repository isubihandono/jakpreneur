<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class RefTtdWuib extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'ref_ttd_wuib';

  protected $fillable = [
    'kode_skpd',
    'skpd_id',
    'skpd_nama',
    'kasudin_nrk',
    'kasudin_nama',
    'kasudin_jabatan',
    'kasi_nrk',
    'kasi_nama',
    'kasi_jabatan',
    'active',
     ];

  // protected $with = [
  //   'media',
  // ];

  protected $casts = [
    'active' => 'boolean',
  ];

  public const CACHE_TAG = 'kasi';

  // public function getCanEditAttribute()
  // {
  //   return Gate::check('Manage Kasi');
  // }

  // public function getCanDeleteAttribute()
  // {
  //   return Gate::check('Manage Kasi');
  // }

  // public function getVideoAttribute()
  // {
  //   //youtube video url
  //   return 'https://www.youtube.com/embed/'.$this->watch_id;
  //   // return 'https://youtu.be/'.$this->watch_id;
  // }

  // public function getVideoCoverAttribute()
  // {
  //   //youtube video url
  //   return 'https://i.ytimg.com/vi/'.trim($this->watch_id).'/hqdefault.jpg';
  // }

  // public function getVideoThumbnailAttribute()
  // {
  //   //youtube video url
  //   return 'https://i.ytimg.com/vi/'.trim($this->watch_id).'/default.jpg';
  // }

  // public function getHasSlideImageAttribute()
  // {
  //       /* @var Media $media */
  //   return (bool)$this->getMedia('video pemasaran')->first();
  // }

  // public function getSlideImagePathAttribute()
  // {
  //   /** @var Media $media */
  //   if ($media = $this->getMedia('video pemasaran')->first()) {
  //     // return $media->getUrl();
  //     // return str_replace(config('app.url'), '', $media->getUrl());
  //     return str_replace(storage_path().'/app', '', $media->getPath());
  //   }

  //   return '/images/placeholder.png';
  // }

  // public function getThumbnailImagePathAttribute()
  // {
  //   return image_template_url('medium', $this->slide_image_path);
  // }

  // public function getImageAttribute()
  // {
  //   return image_template_url('slide', $this->slide_image_path);
  // }

  // public function getOriginalImageAttribute()
  // {
  //   return image_template_url('original', $this->slide_image_path);
  // }

  // public function scopeActives(Builder $query)
  // {
  //   return $query->where('active', '=', true);
  // }

  // public function scopeInactives(Builder $query)
  // {
  //   return $query->where('active', '=', false);
  // }

  // public function toSearchableArray()
  // {
  //   return [
  //     'id' => $this->id,
  //     'title' => $this->title,
  //     'description' => $this->description,
  //     'active' => $this->active,
  //   ];
  // }

  // public function toArray()
  // {
  //   $attributes = parent::toArray();
  //   return $attributes;
  // }

  // public static function boot()
  // {
  //   parent::boot();

  //   static::saved(function (self $model) {
  //     //jika ada perubahan data maka cache di clear
  //     cache()->tags(self::CACHE_TAG)->flush();
  //   });

  //   // static::deleting(function (self $model) {
  //   static::deleted(function (self $model) {
  //     //jika ada perubahan data maka cache di clear
  //     cache()->tags(self::CACHE_TAG)->flush();
  //   });
  // }
}
