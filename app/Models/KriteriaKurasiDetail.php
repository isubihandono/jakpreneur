<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Builder;

class KriteriaKurasiDetail extends Model
{
  use HasHashSlug;

  protected $table = 'ref_kriteria_kurasi_detail';
  protected $fillable = [
    'id',
    'kriteria_id',
    'nama',
    'deskripsi',
    'active',
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

  public const CACHE_TAG = 'kriteria_kurasi_detail';

  public function kriteriaKurasi()
  {
    return $this->hasOne('App\Models\KriteriaKurasi', 'id', 'kriteria_id');
  }

  public function getKriteriaAttribute()
  {
    return optional($this->kriteriaKurasi)->nama;
  }

  public function getKategoriAttribute()
  {
    return optional($this->kriteriaKurasi)->kategori;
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
