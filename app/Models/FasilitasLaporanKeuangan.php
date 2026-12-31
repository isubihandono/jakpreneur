<?php

namespace App\Models;
use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class FasilitasLaporanKeuangan extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'fasilitas_laporan_keuangan';
  protected $appends = [
    'image',
    'has_fasilitas_laporan_keuangan_image',
    'thumbnail_image_path',
    'original_image',
    'fasilitas_laporan_keuangan_image_path',

    // 'ditampilkan',
    'can_edit',
    'can_delete',
  ];

  protected $fillable = [
    'title',
    'sub_title',
    'urutan_id',
    'description',
    'active',
    'link',
  ];

  protected $with = [
    'media',
  ];

  protected $casts = [
    'active' => 'boolean',
    'has_image' => 'boolean',
  ];

  public const CACHE_TAG = 'fasilitas_laporan_keuangan';

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getHasFasilitasLaporanKeuanganImageAttribute()
  {
    return (bool)$this->getMedia('fasilitas_laporan_keuangan_image')->first();
  }

  public function getFasilitasLaporanKeuanganImagePathAttribute()
  {
    if ($media = $this->getMedia('fasilitas_laporan_keuangan_image')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('medium', $this->fasilitas_laporan_keuangan_image_path);
  }

  public function getImageAttribute()
  {
    return image_template_url('fasilitas_laporan_keuangan_image', $this->fasilitas_laporan_keuangan_image_path);
  }

  public function getOriginalImageAttribute()
  {
    return image_template_url('original', $this->fasilitas_laporan_keuangan_image_path);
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
