<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendampinganJenis extends Model
{
  protected $table = 'pendampingan_jenis';
  protected $fillable = [
    'nama',
    'active',
  ];

  public const CACHE_TAG = 'pendampingan-jenis';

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
