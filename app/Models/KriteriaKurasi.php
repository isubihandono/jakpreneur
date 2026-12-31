<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class KriteriaKurasi extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'ref_kriteria_kurasi';
  protected $fillable = [
    'id',
    'deskripsi',
    'active',
    'kategori',
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

  public const CACHE_TAG = 'kriteria_kurasi';

  public function details()
  {
    return $this->hasMany('App\Models\KriteriaKurasiDetail', 'kriteria_id', 'id');
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function getJumlahKriteriaAttribute()
  {
    return (int)$this->details->count();
  }

  public function getHasImageAttribute()
  {
    return (bool)$this->getMedia('kriteria_kurasi')->first();
  }

  public function getImagePathAttribute()
  {
    if ($media = $this->getMedia('kriteria_kurasi')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder-box.png';
  }

  public function getThumbnailImageAttribute()
  {
    return image_template_url('medium', $this->image_path);
  }

  public function getOriginalImageAttribute()
  {
    return image_template_url('original', $this->image_path);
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
