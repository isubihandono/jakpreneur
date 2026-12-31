<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Pendampingan extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'ref_pendampingan';

  protected $fillable = [
    'nama',
    'cara', //offline: tatap muka, online: video conference
    'lokasi',
    'keterangan',
    'mulai',
    'selesai',
    'quota',
    'skpd_id',
    'active',
    'created_by',
  ];

  protected $dates = ['mulai','selesai'];

  protected $casts = [
    'mulai' => 'date:Y-m-d',
    'selesai' => 'date:Y-m-d',
  ];

  public const CACHE_TAG = 'pendampingan';

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd','skpd_id','id');
  }

  public function creator()
  {
    return $this->belongsTo('App\Models\Users','creator_by','id');
  }

  /**
   * Scope a query to only include Actives
   *
   * @param  \Illuminate\Database\Eloquent\Builder $query
   * @return \Illuminate\Database\Eloquent\Builder
   */
  public function scopeActives($query)
  {
    return $query->where('active',true);
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->skpd_id)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->skpd_id)->flush();
    });
  }
}
