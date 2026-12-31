<?php

namespace App\Models;

use Gate;
use App\Models\JenisUsaha;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Illuminate\Database\Eloquent\Builder;

class KategoriPilihan extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'ref_category_pilihan';
  protected $fillable = [
    'jenis_usaha_id',
    'background_color',
    'order',
    'active',
  ];
  protected $hidden = ['media'];
  protected $with = ['jenisUsaha'];
  protected $appends = [
    'has_image',
    'image',
    'can_edit',
    'can_delete',
  ];

  protected $casts = [
    'active' => 'boolean',
    'order' => 'integer',
  ];

  public const CACHE_TAG = 'kategori-pilihan';

  public function jenisUsaha()
  {
    return $this->hasOne(JenisUsaha::class, 'id', 'jenis_usaha_id');
  }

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
    return (bool)$this->jenisUsaha->getMedia('jenis_usaha_icon')->first();
  }

  public function getImagePathAttribute()
  {
    if ($media = $this->jenisUsaha->getMedia('jenis_usaha_icon')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder-box.png';
  }

  public function getImageAttribute()
  {
    return image_template_url('medium', $this->image_path);
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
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
