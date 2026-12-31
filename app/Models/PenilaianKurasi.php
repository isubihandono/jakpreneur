<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Builder;

class PenilaianKurasi extends Model
{
  use HasHashSlug;

  protected $table = 'ref_penilaian_kurasi';
  protected $fillable = [
    'nama',
    'field',
    'deskripsi',
    'type',
    'kategori',
    'options',
    'note',
    'active',
    'countable',
    'show_order',
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

  public const CACHE_TAG = 'penilaian_kurasi';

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
