<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Illuminate\Database\Eloquent\Builder;

class Testimonial extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'cms_testimonial';

  protected $fillable = [
    'title',
    'desc',
    'nama_peserta',
    'nama_usaha',
    'order',
    'peserta_id',
    'validated',
    'created_by',
    'active',
  ];
  protected $hidden = ['media'];

  protected $appends = [
    'has_image',
    'image',
    'image_thumbnail',
    'can_edit',
    'can_delete',
  ];

  protected $casts = [
    'active' => 'boolean',
    'order' => 'integer',
  ];

  public const CACHE_TAG = 'testimonial';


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
    return (bool)$this->getMedia('testimonial_image')->first();
  }

  public function getImagePathAttribute()
  {
    if ($media = $this->getMedia('testimonial_image')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getImageAttribute()
  {
    return image_template_url('slide', $this->image_path);
  }

  public function getImageThumbnailAttribute()
  {
    return image_template_url('medium', $this->image_path);
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeValidated(Builder $query)
  {
    return $query->where('validated', '=', 1);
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
