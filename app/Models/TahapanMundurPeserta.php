<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class TahapanMundurPeserta extends Model
{
  use HasHashSlug;

  protected $table = 'tahapan_mundur_peserta';
  protected $fillable = [
    'peserta_id',
    'tahapan_mundur_id',
    'tahapan_dari',
    'tahapan_ke',
  ];

  public const CACHE_TAG = 'tahapan-mundur-peserta';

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
