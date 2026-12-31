<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class JenisUsaha extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'ref_jenis_usaha';
  protected $fillable = [
      'nama',
      'keterangan',
      'active',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
      'active' => 'boolean',
  ];
  protected $hidden = ['media'];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'has_image',
    'image',
    'can_edit',
    'can_delete',
  ];

  public const CACHE_TAG = 'jenis-usaha';


  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
      return Gate::check('Manage Referensi');
  }

  public function getHasImageAttribute()
  {
    return (bool)$this->getMedia('jenis_usaha_icon')->first();
  }

  public function getImagePathAttribute()
  {
    if ($media = $this->getMedia('jenis_usaha_icon')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/assets/jakpreneur/jakpreneur-icon.png';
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
